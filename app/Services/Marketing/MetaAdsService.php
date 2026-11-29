<?php

namespace App\Services\Marketing;

use App\Models\Admin;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\SocialAdInsight;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * ربط Meta (فيسبوك + انستجرام) عبر Graph API.
 *
 *  • syncInsights — صرف ونتائج كل حملة يوماً بيوم من الحساب الإعلاني.
 *  • syncLeads    — Leads فورمات الإعلانات (Lead Ads) تدخل قائمة العملاء المحتملين.
 *
 * البيانات السرّية (التوكن) في ‎.env‎ لا في قاعدة البيانات. راجع config/services.php.
 */
class MetaAdsService
{
    public const PLATFORM = 'meta';

    private const LAST_SYNC_KEY = 'social:meta:last_sync';

    public function configured(): bool
    {
        return filled(config('services.meta.access_token')) && filled(config('services.meta.ad_account_id'));
    }

    public function leadsConfigured(): bool
    {
        return filled(config('services.meta.page_id')) && filled(config('services.meta.page_token'));
    }

    public static function lastSync(): ?Carbon
    {
        $v = Cache::get(self::LAST_SYNC_KEY);

        return $v ? Carbon::parse($v) : null;
    }

    /** مزامنة كاملة: الأداء ثم الـ Leads. ترجع ملخّصاً للعرض. */
    public function syncAll(int $days = 3): array
    {
        $result = ['insights' => 0, 'leads' => 0];

        if ($this->configured()) {
            $result['insights'] = $this->syncInsights(now()->subDays($days)->startOfDay(), now());
        }
        if ($this->leadsConfigured()) {
            $result['leads'] = $this->syncLeads(now()->subDays($days));
        }

        Cache::forever(self::LAST_SYNC_KEY, now()->toIso8601String());

        return $result;
    }

    /**
     * أداء الحملات يوماً بيوم. نعيد كتابة الأيام الأخيرة كل مرّة لأن Meta
     * تُعدّل أرقام الأيام القريبة لعدة أيام بعدها.
     */
    public function syncInsights(Carbon $from, Carbon $to): int
    {
        $account = 'act_' . preg_replace('/^act_/', '', (string) config('services.meta.ad_account_id'));

        $rows = $this->paginate($account . '/insights', [
            'level'          => 'campaign',
            'time_increment' => 1,
            'fields'         => 'campaign_id,campaign_name,spend,impressions,reach,clicks,actions',
            'time_range'     => json_encode(['since' => $from->toDateString(), 'until' => $to->toDateString()]),
            'limit'          => 500,
        ], config('services.meta.access_token'));

        $count = 0;
        foreach ($rows as $row) {
            if (empty($row['campaign_id']) || empty($row['date_start'])) {
                continue;
            }

            SocialAdInsight::updateOrCreate(
                [
                    'platform'             => self::PLATFORM,
                    'external_campaign_id' => $row['campaign_id'],
                    'date'                 => $row['date_start'],
                ],
                [
                    'campaign_name' => $row['campaign_name'] ?? null,
                    'spend'         => (float) ($row['spend'] ?? 0),
                    'impressions'   => (int) ($row['impressions'] ?? 0),
                    'reach'         => (int) ($row['reach'] ?? 0),
                    'clicks'        => (int) ($row['clicks'] ?? 0),
                    'leads'         => $this->leadActions($row['actions'] ?? []),
                ]
            );

            $this->campaignFor($row['campaign_id'], $row['campaign_name'] ?? null);
            $count++;
        }

        return $count;
    }

    /**
     * سحب Leads فورمات الإعلانات من الصفحة. external_id يمنع التكرار،
     * فإعادة السحب آمنة.
     */
    public function syncLeads(Carbon $since): int
    {
        $token = config('services.meta.page_token');
        $forms = $this->paginate(config('services.meta.page_id') . '/leadgen_forms', [
            'fields' => 'id,name,status',
            'limit'  => 100,
        ], $token);

        $created = 0;
        foreach ($forms as $form) {
            $leads = $this->paginate($form['id'] . '/leads', [
                'fields'    => 'id,created_time,field_data,campaign_id,campaign_name',
                'filtering' => json_encode([[
                    'field' => 'time_created', 'operator' => 'GREATER_THAN', 'value' => $since->timestamp,
                ]]),
                'limit'     => 100,
            ], $token);

            foreach ($leads as $row) {
                if (Lead::withTrashed()->where('external_id', $row['id'])->exists()) {
                    continue;
                }

                $fields = $this->fieldMap($row['field_data'] ?? []);
                $phone  = $fields['phone_number'] ?? $fields['phone'] ?? null;

                if (! $phone) {
                    continue; // Lead بلا رقم لا يُتابَع
                }

                $campaign = ! empty($row['campaign_id'])
                    ? $this->campaignFor($row['campaign_id'], $row['campaign_name'] ?? null)
                    : null;

                Lead::create([
                    'campaign_id' => $campaign?->id,
                    'name'        => $fields['full_name'] ?? $fields['first_name'] ?? 'عميل من إعلان Meta',
                    'phone'       => $phone,
                    'city'        => $fields['city'] ?? null,
                    'branch_id'   => $campaign?->branch_id,
                    'source'      => 'meta_ads',
                    'external_id' => $row['id'],
                    'status'      => 'new',
                    'notes'       => 'من فورم إعلان: ' . ($form['name'] ?? $form['id']),
                ]);
                $created++;
            }
        }

        return $created;
    }

    /**
     * حملة السيستم المقابلة لحملة Meta — تُنشأ تلقائياً أول مرّة،
     * فيقدر فريق التسويق بعدها يحدّد فرعها وميزانيتها.
     */
    private function campaignFor(string $externalId, ?string $name): Campaign
    {
        $campaign = Campaign::withTrashed()
            ->where('platform', self::PLATFORM)
            ->where('external_campaign_id', $externalId)
            ->first();

        if ($campaign) {
            return $campaign;
        }

        $ownerId = config('services.meta.campaign_owner_id')
            ?: Admin::orderBy('id')->value('id');

        return Campaign::create([
            'name'                 => $name ?: 'حملة Meta ' . $externalId,
            'platform'             => self::PLATFORM,
            'external_campaign_id' => $externalId,
            'description'          => 'أُنشئت تلقائياً من ربط Meta.',
            'admin_id'             => $ownerId,
            'active'               => true,
        ]);
    }

    /** عدد الـ Leads من مصفوفة actions (فورم المنصّة أو بكسل الموقع). */
    private function leadActions(array $actions): int
    {
        $types = ['lead', 'onsite_conversion.lead_grouped', 'offsite_conversion.fb_pixel_lead'];
        $max   = 0;

        // نفس الـ Lead قد يتكرّر تحت أكثر من نوع، فنأخذ الأكبر لا المجموع
        foreach ($actions as $a) {
            if (in_array($a['action_type'] ?? '', $types, true)) {
                $max = max($max, (int) ($a['value'] ?? 0));
            }
        }

        return $max;
    }

    private function fieldMap(array $fieldData): array
    {
        $out = [];
        foreach ($fieldData as $f) {
            $out[$f['name'] ?? ''] = $f['values'][0] ?? null;
        }

        return $out;
    }

    /** GET مع متابعة صفحات paging.next. */
    private function paginate(string $path, array $params, ?string $token): array
    {
        if (! $token) {
            throw new RuntimeException('توكن Meta غير مضبوط في ‎.env‎.');
        }

        $version = config('services.meta.graph_version', 'v21.0');
        $url     = "https://graph.facebook.com/{$version}/{$path}";
        $query   = $params + ['access_token' => $token];
        $all     = [];

        for ($page = 0; $url && $page < 50; $page++) {
            $res = Http::timeout(60)->retry(2, 2000, throw: false)->get($url, $query);

            if ($res->failed()) {
                $msg = $res->json('error.message') ?? $res->body();
                Log::error('Meta API error', ['path' => $path, 'status' => $res->status(), 'error' => $msg]);
                throw new RuntimeException('Meta: ' . $msg);
            }

            $all   = array_merge($all, $res->json('data') ?? []);
            $url   = $res->json('paging.next');
            $query = []; // رابط next فيه كل البارامترات
        }

        return $all;
    }
}

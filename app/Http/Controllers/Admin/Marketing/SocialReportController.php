<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\RecruitmentContract;
use App\Models\SocialAdInsight;
use App\Services\Marketing\MetaAdsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * تقرير السوشيال: صرف المنصّة بجانب نتائج السيستم الفعلية.
 *
 * المنصّة تعرف الصرف والضغطات والـ Leads؛ السيستم وحده يعرف مين اتعاقد.
 * الجمع بينهما يعطي «تكلفة العقد» لكل حملة — وهو الرقم اللي يحدّد فين نصرف.
 */
class SocialReportController extends Controller
{
    public function index(Request $request, MetaAdsService $meta)
    {
        $from = $this->date($request->input('from'), now()->subDays(29));
        $to   = $this->date($request->input('to'), now());

        $insights = SocialAdInsight::where('platform', MetaAdsService::PLATFORM)
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('external_campaign_id, MAX(campaign_name) as campaign_name,
                         SUM(spend) as spend, SUM(impressions) as impressions,
                         SUM(clicks) as clicks, SUM(leads) as platform_leads')
            ->groupBy('external_campaign_id')
            ->orderByDesc('spend')
            ->get();

        $campaigns = Campaign::where('platform', MetaAdsService::PLATFORM)
            ->whereIn('external_campaign_id', $insights->pluck('external_campaign_id'))
            ->get()->keyBy('external_campaign_id');

        $rows = $insights->map(function ($i) use ($campaigns, $from, $to) {
            $campaign = $campaigns->get($i->external_campaign_id);

            $leadsQ = Lead::where('campaign_id', $campaign?->id ?? 0)
                ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

            $systemLeads = (clone $leadsQ)->count();
            $clientIds   = (clone $leadsQ)->whereNotNull('client_id')->pluck('client_id');
            $contracts   = $clientIds->isEmpty() ? 0 : RecruitmentContract::whereIn('client_id', $clientIds)->count();

            $spend = (float) $i->spend;

            return (object) [
                'name'              => $i->campaign_name,
                'campaign'          => $campaign,
                'spend'             => $spend,
                'impressions'       => (int) $i->impressions,
                'clicks'            => (int) $i->clicks,
                'ctr'               => $i->impressions ? round($i->clicks / $i->impressions * 100, 2) : 0,
                'platform_leads'    => (int) $i->platform_leads,
                'system_leads'      => $systemLeads,
                'contracts'         => $contracts,
                'cost_per_lead'     => $systemLeads ? round($spend / $systemLeads, 2) : null,
                'cost_per_contract' => $contracts ? round($spend / $contracts, 2) : null,
            ];
        });

        $totals = [
            'spend'          => $rows->sum('spend'),
            'impressions'    => $rows->sum('impressions'),
            'clicks'         => $rows->sum('clicks'),
            'platform_leads' => $rows->sum('platform_leads'),
            'system_leads'   => $rows->sum('system_leads'),
            'contracts'      => $rows->sum('contracts'),
        ];

        // الصرف اليومي للرسم
        $daily = SocialAdInsight::where('platform', MetaAdsService::PLATFORM)
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('date, SUM(spend) as spend, SUM(leads) as leads')
            ->groupBy('date')->orderBy('date')->get();

        return view('admin.marketing.social-report', [
            'rows'       => $rows,
            'totals'     => $totals,
            'daily'      => $daily,
            'from'       => $from,
            'to'         => $to,
            'configured' => $meta->configured(),
            'leadsReady' => $meta->leadsConfigured(),
            'lastSync'   => MetaAdsService::lastSync(),
        ]);
    }

    /** زر «مزامنة الآن». */
    public function sync(MetaAdsService $meta)
    {
        try {
            $r = $meta->syncAll(7);
        } catch (\Throwable $e) {
            return back()->with('error', 'فشلت المزامنة: ' . $e->getMessage());
        }

        return back()->with('success', "تمت المزامنة — {$r['insights']} سطر أداء، و{$r['leads']} Lead جديد.");
    }

    private function date(?string $v, Carbon $default): Carbon
    {
        try {
            return $v ? Carbon::parse($v) : $default;
        } catch (\Throwable) {
            return $default;
        }
    }
}

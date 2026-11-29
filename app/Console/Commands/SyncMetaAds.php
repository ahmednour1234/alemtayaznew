<?php

namespace App\Console\Commands;

use App\Services\Marketing\MetaAdsService;
use Illuminate\Console\Command;

/** مزامنة إعلانات Meta: الأداء اليومي + Leads فورمات الإعلانات. */
class SyncMetaAds extends Command
{
    protected $signature = 'social:sync-meta {--days=3 : كام يوم يتسحب للوراء}';

    protected $description = 'سحب أداء حملات Meta و Leads فورمات الإعلانات';

    public function handle(MetaAdsService $meta): int
    {
        if (! $meta->configured() && ! $meta->leadsConfigured()) {
            $this->warn('ربط Meta غير مضبوط — راجع متغيّرات META_* في ‎.env‎.');
            return self::SUCCESS;
        }

        $r = $meta->syncAll(max(1, (int) $this->option('days')));

        $this->info("أداء: {$r['insights']} سطر · Leads جديدة: {$r['leads']}");

        return self::SUCCESS;
    }
}

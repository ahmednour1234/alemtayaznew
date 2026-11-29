<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** أداء حملة إعلانية في يوم واحد كما تُرجعه المنصّة (Meta ...). */
class SocialAdInsight extends Model
{
    protected $fillable = [
        'platform', 'external_campaign_id', 'campaign_name', 'date',
        'spend', 'impressions', 'reach', 'clicks', 'leads',
    ];

    protected function casts(): array
    {
        return [
            'date'  => 'date',
            'spend' => 'decimal:2',
        ];
    }
}

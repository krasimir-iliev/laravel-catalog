<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class GoogleAnalyticsOverview extends GoogleAnalytics
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'date',
        'device_category',
        'operating_system',
        'browser',
        'continent',
        'country',
        'city',
        'visitors',
        'pageviews',
    ];

    /**
     * Scope a query return summary by dimension.
     */
    public function scopeSummaryByDimension(Builder $query): Builder
    {
        return $query->select([
            'device_category',
            'operating_system',
            'browser',
            'continent',
            'country',
            'city',
            DB::raw('SUM(visitors) as visitors'),
            DB::raw('SUM(pageviews) as pageviews'),
        ])->groupBy([
            'device_category',
            'operating_system',
            'browser',
            'continent',
            'country',
            'city',
        ]);
    }
}

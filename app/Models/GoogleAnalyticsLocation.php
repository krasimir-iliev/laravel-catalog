<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class GoogleAnalyticsLocation extends GoogleAnalytics
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'date',
        'continent',
        'country',
        'city',
        'visitors',
        'pageviews',
    ];

    /**
     * Scope a query return total data.
     */
    public function scopeTotalData(Builder $query): Builder
    {
        return $query->select([
            'continent',
            'country',
            'city',
            DB::raw('SUM(visitors) as visitors'),
            DB::raw('SUM(pageviews) as pageviews'),
        ])->groupBy([
            'continent',
            'country',
            'city',
        ]);
    }
}

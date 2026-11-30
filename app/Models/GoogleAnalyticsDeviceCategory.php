<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class GoogleAnalyticsDeviceCategory extends GoogleAnalytics
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'date',
        'name',
        'visitors',
        'pageviews',
    ];

    /**
     * Scope a query return total data.
     */
    public function scopeTotalData(Builder $query): Builder
    {
        return $query->select([
            'name',
            DB::raw('SUM(visitors) as visitors'),
            DB::raw('SUM(pageviews) as pageviews'),
        ])->groupBy('name');
    }
}

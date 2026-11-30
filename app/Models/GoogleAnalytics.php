<?php

namespace App\Models;

use App\Traits\SerializeDate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GoogleAnalytics extends Model
{
    use SerializeDate;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    /**
     * Get the formatted date attribute.
     */
    public function getDateAttribute(?string $value): string
    {
        return Carbon::parse($value)->format(config('app.date_format'));
    }

    /**
     * Scope a query return summary by date.
     */
    public function scopeSummaryByDate(Builder $query): Builder
    {
        return $query->select([
            'date',
            DB::raw('SUM(visitors) as visitors'),
            DB::raw('SUM(pageviews) as pageviews'),
        ])->groupBy('date');
    }
}

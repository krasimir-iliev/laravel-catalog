<?php

namespace App\Jobs;

use App\Models\GoogleAnalyticsUrl;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class ProcessGoogleAnalyticsUrl implements ShouldQueue
{
    use Queueable;

    /**
     * @var Period
     */
    protected Period $period;

    /**
     * Create a new job instance.
     */
    public function __construct(int $days)
    {
        $this->period = Period::days($days);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $offset = 0;

        do {
            $data = Analytics::get(
                $this->period,
                metrics: [
                    'activeUsers',
                    'screenPageViews',
                ],
                dimensions: [
                    'date',
                    'pagePath',
                    'pageTitle',
                ],
                offset: $offset
            )->map(function ($row) {
                GoogleAnalyticsUrl::updateOrCreate([
                    'date' => Carbon::parse($row['date'])->format('Y-m-d'),
                    'path' => $row['pagePath'],
                    'title' => $row['pageTitle'],
                ], [
                    'visitors' => $row['activeUsers'],
                    'pageviews' => $row['screenPageViews'],
                ]);
            });

            $offset += 10;
        } while ($data->isNotEmpty());
    }
}

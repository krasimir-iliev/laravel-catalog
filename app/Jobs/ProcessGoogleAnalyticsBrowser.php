<?php

namespace App\Jobs;

use App\Models\GoogleAnalyticsBrowser;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class ProcessGoogleAnalyticsBrowser implements ShouldQueue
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
                    'browser',
                ],
                offset: $offset
            )->map(function ($row) {
                GoogleAnalyticsBrowser::updateOrCreate([
                    'date' => Carbon::parse($row['date'])->format('Y-m-d'),
                    'name' => $row['browser'],
                ], [
                    'visitors' => $row['activeUsers'],
                    'pageviews' => $row['screenPageViews'],
                ]);
            });

            $offset += 10;
        } while ($data->isNotEmpty());
    }
}

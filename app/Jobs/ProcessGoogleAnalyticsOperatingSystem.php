<?php

namespace App\Jobs;

use App\Models\GoogleAnalyticsOperatingSystem;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class ProcessGoogleAnalyticsOperatingSystem implements ShouldQueue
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
                    'operatingSystem',
                    'operatingSystemVersion',
                ],
                offset: $offset
            )->map(function ($row) {
                GoogleAnalyticsOperatingSystem::updateOrCreate([
                    'date' => Carbon::parse($row['date'])->format('Y-m-d'),
                    'name' => $row['operatingSystem'],
                    'version' => $row['operatingSystemVersion'],
                ], [
                    'visitors' => $row['activeUsers'],
                    'pageviews' => $row['screenPageViews'],
                ]);
            });

            $offset += 10;
        } while ($data->isNotEmpty());
    }
}

<?php

namespace App\Jobs;

use App\Models\GoogleAnalyticsLanguage;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;

class ProcessGoogleAnalyticsLanguage implements ShouldQueue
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
                    'language',
                    'languageCode',
                ],
                offset: $offset
            )->map(function ($row) {
                GoogleAnalyticsLanguage::updateOrCreate([
                    'date' => Carbon::parse($row['date'])->format('Y-m-d'),
                    'name' => $row['language'],
                    'code' => $row['languageCode'],
                ], [
                    'visitors' => $row['activeUsers'],
                    'pageviews' => $row['screenPageViews'],
                ]);
            });

            $offset += 10;
        } while ($data->isNotEmpty());
    }
}

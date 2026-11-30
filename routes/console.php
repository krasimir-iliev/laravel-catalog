<?php

use App\Jobs\ProcessGoogleAnalyticsBrowser;
use App\Jobs\ProcessGoogleAnalyticsDeviceCategory;
use App\Jobs\ProcessGoogleAnalyticsLanguage;
use App\Jobs\ProcessGoogleAnalyticsLocation;
use App\Jobs\ProcessGoogleAnalyticsOperatingSystem;
use App\Jobs\ProcessGoogleAnalyticsOverview;
use App\Jobs\ProcessGoogleAnalyticsUrl;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ProcessGoogleAnalyticsOverview(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsUrl(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsLocation(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsLanguage(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsBrowser(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsDeviceCategory(2))->daily();
Schedule::job(new ProcessGoogleAnalyticsOperatingSystem(2))->daily();

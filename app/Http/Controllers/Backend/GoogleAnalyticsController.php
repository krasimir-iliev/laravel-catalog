<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessGoogleAnalyticsBrowser;
use App\Jobs\ProcessGoogleAnalyticsDeviceCategory;
use App\Jobs\ProcessGoogleAnalyticsLanguage;
use App\Jobs\ProcessGoogleAnalyticsLocation;
use App\Jobs\ProcessGoogleAnalyticsOperatingSystem;
use App\Jobs\ProcessGoogleAnalyticsOverview;
use App\Jobs\ProcessGoogleAnalyticsUrl;
use App\Models\GoogleAnalyticsBrowser;
use App\Models\GoogleAnalyticsDeviceCategory;
use App\Models\GoogleAnalyticsLanguage;
use App\Models\GoogleAnalyticsLocation;
use App\Models\GoogleAnalyticsOperatingSystem;
use App\Models\GoogleAnalyticsOverview;
use App\Models\GoogleAnalyticsUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GoogleAnalyticsController extends Controller
{
    /**
     * @var int Number of days to synchronize.
     */
    protected int $days;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->days = 2;
    }

    /**
     * Display Google Analytics overview statistics.
     */
    public function overview(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $overview = GoogleAnalyticsOverview::query();

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $overview->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $overview->summaryByDate();

                return [
                    'date' => $overview->pluck('date')->toJson(),
                    'visitors' => $overview->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $overview->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $data = [];
            $overview = $overview->summaryByDimension()->get();

            foreach (
                [
                    'visitors' => 'Visitors',
                    'pageviews' => 'Page Views',
                ] as $metric => $name
            ) {
                $children = [];

                if ($sum = $overview->sum($metric)) {
                    $children = $overview->groupBy('device_category')->map(function ($data, $key) use ($metric, $sum) {
                        return [
                            'name' => $key . ':',
                            'color' => 'rgba(0, 105, 217, ' . (1 / $sum * $data->sum($metric)) . ')',
                            'children' => $data->groupBy('operating_system')->map(function ($data, $key) use ($metric, $sum) {
                                return [
                                    'name' => $key . ':',
                                    'color' => 'rgba(0, 105, 217, ' . (2 / $sum * $data->sum($metric)) . ')',
                                    'children' => $data->groupBy('browser')->map(function ($data, $key) use ($metric, $sum) {
                                        return [
                                            'name' => $key . ':',
                                            'color' => 'rgba(0, 105, 217, ' . (3 / $sum * $data->sum($metric)) . ')',
                                            'children' => $data->groupBy('continent')->map(function ($data, $key) use ($metric, $sum) {
                                                return [
                                                    'name' => $key . ':',
                                                    'color' => 'rgba(0, 105, 217, ' . (3 / $sum * $data->sum($metric)) . ')',
                                                    'children' => $data->groupBy('country')->map(function ($data, $key) use ($metric, $sum) {
                                                        return [
                                                            'name' => $key . ':',
                                                            'color' => 'rgba(0, 105, 217, ' . (3 / $sum * $data->sum($metric)) . ')',
                                                            'children' => $data->groupBy('city')->map(function ($data, $key) use ($metric, $sum) {
                                                                return [
                                                                    'name' => $key . ':',
                                                                    'color' => 'rgba(0, 105, 217, ' . (3 / $sum * $data->sum($metric)) . ')',
                                                                    'size' => $data->sum($metric),
                                                                ];
                                                            })->values()
                                                        ];
                                                    })->values()
                                                ];
                                            })->values()
                                        ];
                                    })->values()
                                ];
                            })->values()
                        ];
                    })->values();
                }

                $data[$metric] = collect([
                    'name' => __($name) . ':',
                    'color' => 'rgb(0, 105, 217)',
                    'children' => $children,
                ])->toJson();
            }

            return $data;
        }

        return view('backend.google-analytics.overview');
    }

    /**
     * Display URL statistics.
     */
    public function urls(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $urls = GoogleAnalyticsUrl::query();

            if ($request->input('path')) {
                $urls->where('path', $request->input('path'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $urls->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $urls->summaryByDate();

                return [
                    'date' => $urls->pluck('date')->toJson(),
                    'visitors' => $urls->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $urls->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $urls->totalData();

            return DataTables::eloquent($urls)
                ->make(true);
        }

        $urls = GoogleAnalyticsUrl::distinct('path')->select('path')->get();

        return view('backend.google-analytics.urls', compact('urls'));
    }

    /**
     * Display location statistics.
     */
    public function locations(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $locations = GoogleAnalyticsLocation::query();

            if ($request->input('continent')) {
                $locations->where('continent', $request->input('continent'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $locations->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $locations->summaryByDate();

                return [
                    'date' => $locations->pluck('date')->toJson(),
                    'visitors' => $locations->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $locations->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $locations->totalData();

            return DataTables::eloquent($locations)
                ->make(true);
        }

        $locationContinents = GoogleAnalyticsLocation::distinct('continent')->select('continent')->get();

        return view('backend.google-analytics.locations', compact('locationContinents'));
    }

    /**
     * Display language statistics.
     */
    public function languages(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $languages = GoogleAnalyticsLanguage::query();

            if ($request->input('name')) {
                $languages->where('name', $request->input('name'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $languages->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $languages->summaryByDate();

                return [
                    'date' => $languages->pluck('date')->toJson(),
                    'visitors' => $languages->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $languages->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $languages->totalData();

            return DataTables::eloquent($languages)
                ->make(true);
        }

        $languages = GoogleAnalyticsLanguage::distinct('name')->select('name')->get();

        return view('backend.google-analytics.languages', compact('languages'));
    }

    /**
     * Display browser statistics.
     */
    public function browsers(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $browsers = GoogleAnalyticsBrowser::query();

            if ($request->input('name')) {
                $browsers->where('name', $request->input('name'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $browsers->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $browsers->summaryByDate();

                return [
                    'date' => $browsers->pluck('date')->toJson(),
                    'visitors' => $browsers->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $browsers->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $browsers->totalData();

            return DataTables::eloquent($browsers)
                ->make(true);
        }

        $browsers = GoogleAnalyticsBrowser::distinct('name')->select('name')->get();

        return view('backend.google-analytics.browsers', compact('browsers'));
    }

    /**
     * Display operating system statistics.
     */
    public function operatingSystems(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $operatingSystems = GoogleAnalyticsOperatingSystem::query();

            if ($request->input('name')) {
                $operatingSystems->where('name', $request->input('name'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $operatingSystems->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $operatingSystems->summaryByDate();

                return [
                    'date' => $operatingSystems->pluck('date')->toJson(),
                    'visitors' => $operatingSystems->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $operatingSystems->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $operatingSystems->totalData();

            return DataTables::eloquent($operatingSystems)
                ->make(true);
        }

        $operatingSystems = GoogleAnalyticsOperatingSystem::distinct('name')->select('name')->get();

        return view('backend.google-analytics.operating-systems', compact('operatingSystems'));
    }

    /**
     * Display device category statistics.
     */
    public function deviceCategories(Request $request): View|JsonResponse|array
    {
        if ($request->ajax()) {
            $deviceCategories = GoogleAnalyticsDeviceCategory::query();

            if ($request->input('name')) {
                $deviceCategories->where('name', $request->input('name'));
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $deviceCategories->whereBetween('date', [$startDate, $endDate]);
            }

            if ($request->has('highcharts')) {
                $deviceCategories->summaryByDate();

                return [
                    'date' => $deviceCategories->pluck('date')->toJson(),
                    'visitors' => $deviceCategories->pluck('visitors')->toJson(JSON_NUMERIC_CHECK),
                    'pageviews' => $deviceCategories->pluck('pageviews')->toJson(JSON_NUMERIC_CHECK),
                ];
            }

            $deviceCategories->totalData();

            return DataTables::eloquent($deviceCategories)
                ->make(true);
        }

        $deviceCategories = GoogleAnalyticsDeviceCategory::distinct('name')->select('name')->get();

        return view('backend.google-analytics.device-categories', compact('deviceCategories'));
    }

    /**
     * Synchronize overview data.
     */
    public function syncOverview(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsOverview($this->days));

        return redirect()->route('backend.google-analytics.overview')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize URL data.
     */
    public function syncUrls(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsUrl($this->days));

        return redirect()->route('backend.google-analytics.urls')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize location data.
     */
    public function syncLocations(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsLocation($this->days));

        return redirect()->route('backend.google-analytics.locations')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize language data.
     */
    public function syncLanguages(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsLanguage($this->days));

        return redirect()->route('backend.google-analytics.languages')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize browser data.
     */
    public function syncBrowsers(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsBrowser($this->days));

        return redirect()->route('backend.google-analytics.browsers')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize operating system data.
     */
    public function syncOperatingSystems(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsOperatingSystem($this->days));

        return redirect()->route('backend.google-analytics.operating-systems')
            ->withSuccess(__('Synchronization successfully!'));
    }

    /**
     * Synchronize device category data.
     */
    public function syncDeviceCategories(): RedirectResponse
    {
        dispatch(new ProcessGoogleAnalyticsDeviceCategory($this->days));

        return redirect()->route('backend.google-analytics.device-categories')
            ->withSuccess(__('Synchronization successfully!'));
    }
}

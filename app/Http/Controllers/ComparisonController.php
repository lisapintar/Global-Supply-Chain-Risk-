<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\ComparisonHistory;
use App\Models\EconomicDataCache;
use App\Models\WeatherCache;
use App\Models\CurrencyCache;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComparisonController extends Controller
{
    public function __construct(private ExchangeRateService $exchange) {}

    public function index()
    {
        $countries = Country::orderBy('name')->get();
        return view('compare.index', compact('countries'));
    }

    public function compare(Request $request)
    {
        $request->validate([
            'country1' => 'required|string|max:5',
            'country2' => 'required|string|max:5|different:country1',
        ]);

        $c1 = Country::where('code', strtoupper($request->country1))->firstOrFail();
        $c2 = Country::where('code', strtoupper($request->country2))->firstOrFail();

        // Ambil rates sekali saja (dari cache jika ada)
        $rates = $this->exchange->getRates('USD');

        $data1 = $this->buildCountryData($c1, $rates);
        $data2 = $this->buildCountryData($c2, $rates);

        if (Auth::check()) {
            ComparisonHistory::create([
                'user_id'        => Auth::id(),
                'country_code_1' => $c1->code,
                'country_code_2' => $c2->code,
            ]);
        }

        return response()->json([
            'country1' => $data1,
            'country2' => $data2,
        ]);
    }

    private function buildCountryData(Country $country, array $rates): array
    {
        // 1. Risk score dari database (tidak perlu API)
        $risk = RiskScore::where('country_code', $country->code)
            ->latest('calculated_at')->first();

        // 2. Weather dari cache lokal (tidak fetch ulang ke API)
        $weather = WeatherCache::where('country_code', $country->code)
            ->latest('cached_at')->first();

        $weatherData = $weather ? [
            'temperature'       => $weather->temperature,
            'wind_speed'        => $weather->wind_speed,
            'rainfall'          => $weather->rainfall,
            'storm_risk'        => $weather->storm_risk,
            'weather_condition' => $weather->weather_condition,
        ] : [
            'temperature' => '—', 'wind_speed' => '—',
            'rainfall' => '—', 'storm_risk' => 'unknown',
            'weather_condition' => 'Data belum tersedia'
        ];

        // 3. Economic data dari cache lokal (tidak fetch ke World Bank)
        $gdpRow = EconomicDataCache::where('country_code', $country->code)
            ->where('indicator', 'gdp')
            ->orderByDesc('year')->first();

        $infRow = EconomicDataCache::where('country_code', $country->code)
            ->where('indicator', 'inflation')
            ->orderByDesc('year')->first();

        $expRow = EconomicDataCache::where('country_code', $country->code)
            ->where('indicator', 'exports')
            ->orderByDesc('year')->first();

        $impRow = EconomicDataCache::where('country_code', $country->code)
            ->where('indicator', 'imports')
            ->orderByDesc('year')->first();

        $gdp        = $gdpRow?->value;
        $inflation  = $infRow?->value;
        $exports    = $expRow?->value;
        $imports    = $impRow?->value;

        // 4. Currency dari rates yang sudah diambil
        $currRate = $rates[$country->currency_code] ?? null;

        return [
            'code'            => $country->code,
            'name'            => $country->name,
            'flag_url'        => $country->flag_url,
            'region'          => $country->region,
            'capital'         => $country->capital,
            'currency_code'   => $country->currency_code,
            'currency_name'   => $country->currency_name,

            // Economic
            'gdp'                  => $gdp,
            'gdp_formatted'        => $gdp ? '$'.number_format($gdp/1e9,1).' Miliar' : 'Belum ada data',
            'gdp_year'             => $gdpRow?->year,
            'inflation'            => $inflation,
            'inflation_formatted'  => $inflation ? number_format($inflation,1).'%' : 'Belum ada data',
            'exports'              => $exports,
            'exports_formatted'    => $exports ? '$'.number_format($exports/1e9,1).' Miliar' : '—',
            'imports'              => $imports,
            'imports_formatted'    => $imports ? '$'.number_format($imports/1e9,1).' Miliar' : '—',
            'population'           => $country->population,
            'population_formatted' => $country->population
                ? number_format($country->population/1e6,1).' Juta' : '—',

            // Currency
            'currency_rate'           => $currRate,
            'currency_rate_formatted' => $currRate
                ? number_format($currRate, $currRate > 100 ? 0 : 4).' '.$country->currency_code.' per 1 USD'
                : '—',

            // Weather
            'weather'           => $weatherData,
            'temperature'       => $weatherData['temperature'].'°C',
            'wind_speed'        => $weatherData['wind_speed'].' km/j',
            'rainfall'          => $weatherData['rainfall'].' mm',
            'storm_risk'        => strtoupper($weatherData['storm_risk']),
            'weather_condition' => $weatherData['weather_condition'],

            // Risk
            'risk_score'      => $risk?->total_score     ?? 0,
            'risk_level'      => $risk?->risk_level      ?? 'unknown',
            'weather_score'   => $risk?->weather_score   ?? 0,
            'inflation_score' => $risk?->inflation_score ?? 0,
            'currency_score'  => $risk?->currency_score  ?? 0,
            'news_score'      => $risk?->news_score      ?? 0,
        ];
    }
}

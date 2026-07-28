<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Services\WorldBankService;
use App\Services\WeatherService;
use App\Services\ExchangeRateService;
use App\Services\RestCountriesService;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function __construct(
        private WorldBankService      $worldBank,
        private WeatherService        $weather,
        private ExchangeRateService   $exchange,
        private RestCountriesService  $restCountries,
    ) {}

    public function index(Request $request)
    {
        $query = Country::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        $countries = $query->get()->map(function ($c) {
            $risk = RiskScore::where('country_code', $c->code)->latest('calculated_at')->first();
            $c->risk = $risk;
            return $c;
        });

        $regions = Country::distinct()->pluck('region');

        return view('countries.index', compact('countries', 'regions'));
    }

    public function show(string $code)
    {
        $country = Country::where('code', strtoupper($code))->firstOrFail();

        // Fetch data dari REST Countries API — hanya jika cache belum ada (cache 12 jam via Laravel Cache)
        $restData = $this->restCountries->getCountryDetail($country->code);

        // Update data negara hanya jika ada perubahan signifikan
        if ($restData && !empty($restData['name'])) {
            if ($country->flag_url !== ($restData['flag_url'] ?? $country->flag_url)) {
                $country->update(['flag_url' => $restData['flag_url']]);
                $country->refresh();
            }
        }

        // Economic data — ambil dari cache dulu, fetch hanya jika belum ada
        $cached = \App\Models\EconomicDataCache::where('country_code', $country->code)
            ->where('cached_at', '>=', now()->subHours(24))
            ->count();

        if ($cached > 0) {
            // Pakai data dari cache lokal
            $gdpRows = \App\Models\EconomicDataCache::where('country_code', $country->code)->where('indicator','gdp')->orderBy('year')->get();
            $infRows = \App\Models\EconomicDataCache::where('country_code', $country->code)->where('indicator','inflation')->orderBy('year')->get();
            $expRows = \App\Models\EconomicDataCache::where('country_code', $country->code)->where('indicator','exports')->orderBy('year')->get();
            $impRows = \App\Models\EconomicDataCache::where('country_code', $country->code)->where('indicator','imports')->orderBy('year')->get();

            $econData = [
                'gdp'       => $gdpRows->map(fn($r) => ['value'=>$r->value,'year'=>$r->year])->toArray(),
                'inflation' => $infRows->map(fn($r) => ['value'=>$r->value,'year'=>$r->year])->toArray(),
                'exports'   => $expRows->map(fn($r) => ['value'=>$r->value,'year'=>$r->year])->toArray(),
                'imports'   => $impRows->map(fn($r) => ['value'=>$r->value,'year'=>$r->year])->toArray(),
            ];
        } else {
            // Fetch dari World Bank API (background, async tidak tersedia di PHP sync)
            $econData = $this->worldBank->getEconomicData($country->code);
        }

        $gdpSeries = collect($econData['gdp']       ?? [])->sortBy('year')->values();
        $infSeries = collect($econData['inflation']  ?? [])->sortBy('year')->values();
        $expSeries = collect($econData['exports']    ?? [])->sortBy('year')->values();
        $impSeries = collect($econData['imports']    ?? [])->sortBy('year')->values();

        // Weather — gunakan cache jika masih fresh (1 jam)
        $weatherCache = \App\Models\WeatherCache::where('country_code', $country->code)
            ->where('cached_at', '>=', now()->subHour())
            ->first();

        if ($weatherCache) {
            $weatherData = $weatherCache->toArray();
        } else {
            $weatherData = $this->weather->getWeather($country->code, $country->lat, $country->lng);
        }

        // Currency dari cache lokal
        $rates    = $this->exchange->getRates('USD');
        $currRate = $rates[$country->currency_code] ?? null;

        // Risk score terbaru
        $riskScore = RiskScore::where('country_code', $country->code)->latest('calculated_at')->first();

        return view('countries.show', compact(
            'country', 'restData', 'econData',
            'gdpSeries', 'infSeries', 'expSeries', 'impSeries',
            'weatherData', 'currRate', 'riskScore'
        ));
    }

    public function search(Request $request)
    {
        $countries = Country::where('name', 'like', '%' . $request->q . '%')
            ->orWhere('code', 'like', '%' . $request->q . '%')
            ->limit(10)
            ->get(['id', 'name', 'code', 'flag_url', 'region']);

        return response()->json($countries);
    }

    // Sync data negara dari REST Countries API (admin action)
    public function syncFromApi()
    {
        $result = $this->restCountries->syncCountries();
        return response()->json([
            'success' => true,
            'updated' => count($result['updated']),
            'failed'  => count($result['failed']),
            'details' => $result,
        ]);
    }

    public function apiIndex()
    {
        $countries = Country::all()->map(function ($c) {
            $risk = RiskScore::where('country_code', $c->code)->latest('calculated_at')->first();
            return array_merge($c->toArray(), ['risk' => $risk]);
        });
        return response()->json($countries);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\ComparisonHistory;
use App\Services\WorldBankService;
use App\Services\WeatherService;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComparisonController extends Controller
{
    public function __construct(
        private WorldBankService    $worldBank,
        private WeatherService      $weather,
        private ExchangeRateService $exchange,
    ) {}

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

        $data1 = $this->buildCountryData($c1);
        $data2 = $this->buildCountryData($c2);

        // Save comparison history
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

    private function buildCountryData(Country $country): array
    {
        $risk    = RiskScore::where('country_code', $country->code)->latest('calculated_at')->first();
        $weather = $this->weather->getWeather($country->code, $country->lat, $country->lng);
        $rates   = $this->exchange->getRates('USD');
        $gdp     = $this->worldBank->getLatestValue($country->code, 'gdp');
        $inflation = $this->worldBank->getLatestValue($country->code, 'inflation');

        return [
            'code'          => $country->code,
            'name'          => $country->name,
            'flag_url'      => $country->flag_url,
            'region'        => $country->region,
            'currency_code' => $country->currency_code,
            'gdp'           => $gdp,
            'inflation'     => $inflation,
            'population'    => $country->population,
            'currency_rate' => $rates[$country->currency_code] ?? null,
            'weather'       => $weather,
            'risk_score'    => $risk?->total_score ?? 0,
            'risk_level'    => $risk?->risk_level ?? 'unknown',
            'weather_score' => $risk?->weather_score ?? 0,
            'inflation_score'=> $risk?->inflation_score ?? 0,
            'currency_score' => $risk?->currency_score ?? 0,
            'news_score'    => $risk?->news_score ?? 0,
        ];
    }
}

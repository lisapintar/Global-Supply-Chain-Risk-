<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\EconomicDataCache;
use App\Models\CurrencyCache;
use App\Services\WorldBankService;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class DataVisualizationController extends Controller
{
    public function __construct(
        private WorldBankService    $worldBank,
        private ExchangeRateService $exchange,
    ) {}

    public function index()
    {
        $countries = Country::orderBy('name')->get();

        // Ambil semua risk scores terbaru per negara
        $latestIds  = RiskScore::selectRaw('MAX(id) as max_id')->groupBy('country_code')->pluck('max_id');
        $riskScores = RiskScore::whereIn('id', $latestIds)->with('country')->orderByDesc('total_score')->get();

        // GDP data untuk semua negara (dari cache)
        $gdpTrend = [];
        foreach ($countries as $c) {
            $rows = EconomicDataCache::where('country_code', $c->code)
                ->where('indicator', 'gdp')
                ->orderBy('year')
                ->get(['year', 'value']);
            if ($rows->isNotEmpty()) {
                $gdpTrend[] = [
                    'country' => $c->name,
                    'code'    => $c->code,
                    'data'    => $rows->map(fn($r) => ['year' => $r->year, 'value' => round($r->value / 1e9, 1)])->toArray(),
                ];
            }
        }

        // Inflation trend
        $inflationTrend = [];
        foreach ($countries as $c) {
            $rows = EconomicDataCache::where('country_code', $c->code)
                ->where('indicator', 'inflation')
                ->orderBy('year')
                ->get(['year', 'value']);
            if ($rows->isNotEmpty()) {
                $inflationTrend[] = [
                    'country' => $c->name,
                    'code'    => $c->code,
                    'data'    => $rows->map(fn($r) => ['year' => $r->year, 'value' => round($r->value, 2)])->toArray(),
                ];
            }
        }

        // Currency rates saat ini
        $rates          = $this->exchange->getRates('USD');
        $currencyTrend  = $countries->map(function ($c) use ($rates) {
            $rate = $rates[$c->currency_code] ?? null;
            if (!$rate) return null;
            $history = $this->exchange->getSimulatedHistory($c->currency_code, $rate);
            return [
                'country'       => $c->name,
                'code'          => $c->code,
                'currency_code' => $c->currency_code,
                'current_rate'  => $rate,
                'history'       => $history,
            ];
        })->filter()->values()->toArray();

        // Risk trend (semua risk scores per negara)
        $riskTrend = $riskScores->map(fn($r) => [
            'country'        => $r->country->name ?? $r->country_code,
            'code'           => $r->country_code,
            'total_score'    => round($r->total_score, 1),
            'weather_score'  => round($r->weather_score, 1),
            'inflation_score'=> round($r->inflation_score, 1),
            'currency_score' => round($r->currency_score, 1),
            'news_score'     => round($r->news_score, 1),
            'risk_level'     => $r->risk_level,
        ])->toArray();

        return view('visualization.index', compact(
            'countries', 'riskScores', 'gdpTrend',
            'inflationTrend', 'currencyTrend', 'riskTrend'
        ));
    }

    // AJAX: get GDP data for specific country
    public function getGdpData(string $code)
    {
        $data = EconomicDataCache::where('country_code', strtoupper($code))
            ->where('indicator', 'gdp')
            ->orderBy('year')
            ->get(['year', 'value']);

        return response()->json($data->map(fn($r) => [
            'year'  => $r->year,
            'value' => round($r->value / 1e9, 2),
        ]));
    }

    // AJAX: get inflation data for specific country
    public function getInflationData(string $code)
    {
        $data = EconomicDataCache::where('country_code', strtoupper($code))
            ->where('indicator', 'inflation')
            ->orderBy('year')
            ->get(['year', 'value']);

        return response()->json($data->map(fn($r) => [
            'year'  => $r->year,
            'value' => round($r->value, 2),
        ]));
    }

    // AJAX: get risk history data
    public function getRiskData(string $code)
    {
        $scores = RiskScore::where('country_code', strtoupper($code))
            ->orderBy('calculated_at')
            ->get(['total_score', 'weather_score', 'inflation_score', 'currency_score', 'news_score', 'risk_level', 'calculated_at']);

        return response()->json($scores);
    }
}

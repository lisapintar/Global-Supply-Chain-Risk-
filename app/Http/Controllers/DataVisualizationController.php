<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\EconomicDataCache;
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

        // Pastikan data World Bank ada — fetch jika belum
        foreach ($countries->take(5) as $c) {
            $existing = EconomicDataCache::where('country_code', $c->code)->count();
            if ($existing === 0) {
                $this->worldBank->getEconomicData($c->code);
            }
        }

        // GDP trend
        $gdpTrend = [];
        foreach ($countries as $c) {
            $rows = EconomicDataCache::where('country_code', $c->code)
                ->where('indicator', 'gdp')
                ->orderBy('year')->get(['year', 'value']);
            if ($rows->isNotEmpty()) {
                $gdpTrend[] = [
                    'country' => $c->name,
                    'code'    => $c->code,
                    'data'    => $rows->map(fn($r) => [
                        'year'  => $r->year,
                        'value' => round($r->value / 1e9, 1)
                    ])->toArray(),
                ];
            }
        }

        // Inflation trend
        $inflationTrend = [];
        foreach ($countries as $c) {
            $rows = EconomicDataCache::where('country_code', $c->code)
                ->where('indicator', 'inflation')
                ->orderBy('year')->get(['year', 'value']);
            if ($rows->isNotEmpty()) {
                $inflationTrend[] = [
                    'country' => $c->name,
                    'code'    => $c->code,
                    'data'    => $rows->map(fn($r) => [
                        'year'  => $r->year,
                        'value' => round($r->value, 2)
                    ])->toArray(),
                ];
            }
        }

        // Currency rates
        $rates         = $this->exchange->getRates('USD');
        $currencyTrend = [];
        foreach ($countries as $c) {
            $rate = $rates[$c->currency_code] ?? null;
            if (!$rate) continue;
            // Hindari duplikat currency
            $exists = collect($currencyTrend)->firstWhere('currency_code', $c->currency_code);
            if ($exists) continue;
            $history = $this->exchange->getSimulatedHistory($c->currency_code, $rate);
            $currencyTrend[] = [
                'country'       => $c->name,
                'code'          => $c->code,
                'currency_code' => $c->currency_code,
                'current_rate'  => $rate,
                'history'       => $history,
            ];
        }

        // Risk scores
        $latestIds  = RiskScore::selectRaw('MAX(id) as max_id')->groupBy('country_code')->pluck('max_id');
        $riskScores = RiskScore::whereIn('id', $latestIds)->with('country')
            ->orderByDesc('total_score')->get();

        $riskTrend = $riskScores->map(fn($r) => [
            'country'         => $r->country->name ?? $r->country_code,
            'code'            => $r->country_code,
            'total_score'     => round($r->total_score, 1),
            'weather_score'   => round($r->weather_score, 1),
            'inflation_score' => round($r->inflation_score, 1),
            'currency_score'  => round($r->currency_score, 1),
            'news_score'      => round($r->news_score, 1),
            'risk_level'      => $r->risk_level,
        ])->toArray();

        return view('visualization.index', compact(
            'countries', 'riskScores', 'gdpTrend',
            'inflationTrend', 'currencyTrend', 'riskTrend'
        ));
    }
}

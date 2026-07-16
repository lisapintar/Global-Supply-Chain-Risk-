<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\NewsCache;
use App\Models\RiskAlert;
use App\Models\Port;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCountries  = Country::count();
        $avgRisk         = RiskScore::avg('total_score') ?? 0;
        $highRiskCount   = RiskScore::whereIn('risk_level', ['high', 'critical'])
                            ->selectRaw('country_code, MAX(calculated_at) as latest')
                            ->groupBy('country_code')
                            ->get()->count();
        $newsCount       = NewsCache::count();
        $unreadAlerts    = RiskAlert::where('is_read', false)->count();

        // Latest risk scores per country
        $latestRisks = RiskScore::selectRaw('country_code, MAX(id) as max_id')
            ->groupBy('country_code')
            ->get()
            ->pluck('max_id');

        $riskScores = RiskScore::whereIn('id', $latestRisks)
            ->with('country')
            ->orderByDesc('total_score')
            ->limit(10)
            ->get();

        $alerts = RiskAlert::where('is_read', false)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Map data: countries with risk scores
        $mapData = Country::all()->map(function ($c) {
            $risk = RiskScore::where('country_code', $c->code)->latest('calculated_at')->first();
            return [
                'code'       => $c->code,
                'name'       => $c->name,
                'lat'        => $c->lat,
                'lng'        => $c->lng,
                'risk_level' => $risk?->risk_level ?? 'unknown',
                'risk_score' => $risk?->total_score ?? 0,
            ];
        });

        return view('dashboard.index', compact(
            'totalCountries', 'avgRisk', 'highRiskCount',
            'newsCount', 'unreadAlerts', 'riskScores', 'alerts', 'mapData'
        ));
    }
}

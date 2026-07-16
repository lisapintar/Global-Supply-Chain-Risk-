<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RiskScore;
use App\Services\RiskScoringService;
use Illuminate\Http\Request;

class RiskController extends Controller
{
    public function __construct(private RiskScoringService $scoring) {}

    public function index()
    {
        $latestIds = RiskScore::selectRaw('MAX(id) as max_id')
            ->groupBy('country_code')
            ->pluck('max_id');

        $riskScores = RiskScore::whereIn('id', $latestIds)
            ->with('country')
            ->orderByDesc('total_score')
            ->get();

        $countries = Country::all();

        return view('risk.index', compact('riskScores', 'countries'));
    }

    public function calculate(string $code)
    {
        try {
            $result = $this->scoring->calculate(strtoupper($code));
            return response()->json(['success' => true, 'data' => $result]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function apiRisk()
    {
        $latestIds = RiskScore::selectRaw('MAX(id) as max_id')
            ->groupBy('country_code')
            ->pluck('max_id');

        $scores = RiskScore::whereIn('id', $latestIds)
            ->with('country')
            ->get();

        return response()->json($scores);
    }

    public function apiRiskByCode(string $code)
    {
        $score = RiskScore::where('country_code', strtoupper($code))
            ->with('country')
            ->latest('calculated_at')
            ->first();

        if (!$score) {
            return response()->json(['message' => 'No risk data found'], 404);
        }

        return response()->json($score);
    }
}

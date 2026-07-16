<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\Country;
use App\Models\RiskScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    public function index()
    {
        $watchlists = Watchlist::where('user_id', Auth::id())
            ->with('country')
            ->get()
            ->map(function ($w) {
                $risk = RiskScore::where('country_code', $w->country_code)
                    ->latest('calculated_at')->first();
                $w->risk = $risk;
                return $w;
            });

        $countries = Country::all();
        return view('watchlist.index', compact('watchlists', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate(['country_code' => 'required|string|max:5']);

        $exists = Watchlist::where('user_id', Auth::id())
            ->where('country_code', strtoupper($request->country_code))
            ->exists();

        if (!$exists) {
            Watchlist::create([
                'user_id'      => Auth::id(),
                'country_code' => strtoupper($request->country_code),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Country added to watchlist.');
    }

    public function destroy(string $code)
    {
        Watchlist::where('user_id', Auth::id())
            ->where('country_code', strtoupper($code))
            ->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Removed from watchlist.');
    }
}

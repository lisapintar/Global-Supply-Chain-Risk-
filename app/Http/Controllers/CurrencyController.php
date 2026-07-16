<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct(private ExchangeRateService $exchange) {}

    public function index()
    {
        $countries = Country::all();
        $rates     = $this->exchange->getRates('USD');

        // Build currency cards for monitored countries
        $currencyData = $countries->map(function ($c) use ($rates) {
            $rate = $rates[$c->currency_code] ?? null;
            return [
                'country'       => $c->name,
                'code'          => $c->code,
                'currency_code' => $c->currency_code,
                'currency_name' => $c->currency_name,
                'rate'          => $rate,
                'flag_url'      => $c->flag_url,
            ];
        })->filter(fn($c) => $c['rate'] !== null)->values();

        return view('currency.index', compact('currencyData', 'countries'));
    }

    public function getRates(Request $request)
    {
        $base  = $request->input('base', 'USD');
        $rates = $this->exchange->getRates($base);
        return response()->json(['base' => $base, 'rates' => $rates]);
    }

    public function getHistory(Request $request)
    {
        $currency    = $request->input('currency', 'IDR');
        $rates       = $this->exchange->getRates('USD');
        $currentRate = $rates[$currency] ?? 1.0;
        $history     = $this->exchange->getSimulatedHistory($currency, $currentRate);
        return response()->json(['currency' => $currency, 'history' => $history]);
    }

    public function apiCurrency()
    {
        $rates = $this->exchange->getRates('USD');
        return response()->json(['base' => 'USD', 'rates' => $rates]);
    }
}

<?php

namespace App\Services;

use App\Models\CurrencyCache;
use Illuminate\Support\Facades\Http;

class ExchangeRateService
{
    // Baseline USD rates for risk calculation (approximate long-term averages)
    private array $baseline = [
        'IDR' => 15000, 'CNY' => 7.1, 'EUR' => 0.92, 'JPY' => 130,
        'AUD' => 1.52,  'INR' => 82,  'BRL' => 5.2,  'SGD' => 1.35,
        'KRW' => 1300,  'MYR' => 4.4, 'THB' => 35,   'GBP' => 0.79,
    ];

    public function getRates(string $base = 'USD'): array
    {
        $cached = CurrencyCache::where('base_currency', $base)
            ->where('cached_at', '>=', now()->subHour())
            ->get();

        if ($cached->count() > 5) {
            $rates = [];
            foreach ($cached as $c) {
                $rates[$c->target_currency] = $c->rate;
            }
            return $rates;
        }

        try {
            $response = Http::timeout(10)->get("https://open.er-api.com/v6/latest/{$base}");

            if ($response->successful()) {
                $data  = $response->json();
                $rates = $data['rates'] ?? [];

                CurrencyCache::where('base_currency', $base)->delete();
                foreach ($rates as $currency => $rate) {
                    CurrencyCache::create([
                        'base_currency'   => $base,
                        'target_currency' => $currency,
                        'rate'            => $rate,
                        'cached_at'       => now(),
                    ]);
                }
                return $rates;
            }
        } catch (\Exception $e) {
            // fall through
        }

        // Fallback hardcoded rates
        return [
            'IDR' => 16250, 'CNY' => 7.25, 'EUR' => 0.92,
            'JPY' => 157,   'AUD' => 1.54,  'INR' => 83.5,
            'BRL' => 5.4,   'SGD' => 1.34,  'KRW' => 1380,
            'MYR' => 4.7,   'THB' => 36.5,  'GBP' => 0.79,
        ];
    }

    public function calcCurrencyScore(string $currencyCode, float $currentRate): float
    {
        $baseline = $this->baseline[$currencyCode] ?? null;
        if (!$baseline || $baseline == 0) return 30;

        $deviation = abs($currentRate - $baseline) / $baseline * 100; // % deviation

        return match(true) {
            $deviation > 30 => 90,
            $deviation > 20 => 70,
            $deviation > 10 => 50,
            $deviation > 5  => 30,
            default         => 15,
        };
    }

    // Simulate 30-day historical trend using slight random variation around current rate
    public function getSimulatedHistory(string $currency, float $currentRate): array
    {
        $history = [];
        $rate    = $currentRate * 0.97; // start slightly lower
        for ($i = 29; $i >= 0; $i--) {
            $date      = now()->subDays($i)->format('Y-m-d');
            $variation = $rate * (mt_rand(-15, 15) / 1000);
            $rate      = round($rate + $variation, 4);
            $history[] = ['date' => $date, 'rate' => $rate];
        }
        $history[29]['rate'] = $currentRate; // today = actual
        return $history;
    }
}

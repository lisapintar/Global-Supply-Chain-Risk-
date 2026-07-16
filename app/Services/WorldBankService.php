<?php

namespace App\Services;

use App\Models\EconomicDataCache;
use Illuminate\Support\Facades\Http;

class WorldBankService
{
    private array $indicators = [
        'gdp'        => 'NY.GDP.MKTP.CD',
        'inflation'  => 'FP.CPI.TOTL.ZG',
        'population' => 'SP.POP.TOTL',
        'exports'    => 'NE.EXP.GNFS.CD',
        'imports'    => 'NE.IMP.GNFS.CD',
    ];

    public function getEconomicData(string $countryCode): array
    {
        $result = [];

        foreach ($this->indicators as $key => $indicator) {
            $cached = EconomicDataCache::where('country_code', $countryCode)
                ->where('indicator', $key)
                ->where('cached_at', '>=', now()->subHours(24))
                ->orderByDesc('year')
                ->get();

            if ($cached->isNotEmpty()) {
                $result[$key] = $cached->map(fn($r) => [
                    'value' => $r->value,
                    'year'  => $r->year,
                ])->toArray();
                continue;
            }

            try {
                $response = Http::timeout(10)->get(
                    "https://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicator}",
                    ['format' => 'json', 'mrv' => 5, 'per_page' => 5]
                );

                if ($response->successful()) {
                    $data = $response->json();
                    $rows = $data[1] ?? [];

                    EconomicDataCache::where('country_code', $countryCode)
                        ->where('indicator', $key)
                        ->delete();

                    $yearData = [];
                    foreach ($rows as $row) {
                        if ($row['value'] !== null) {
                            EconomicDataCache::create([
                                'country_code' => $countryCode,
                                'indicator'    => $key,
                                'value'        => $row['value'],
                                'year'         => (int) $row['date'],
                                'cached_at'    => now(),
                            ]);
                            $yearData[] = ['value' => $row['value'], 'year' => (int) $row['date']];
                        }
                    }
                    $result[$key] = $yearData;
                }
            } catch (\Exception $e) {
                $result[$key] = [];
            }
        }

        return $result;
    }

    public function getLatestValue(string $countryCode, string $indicator): ?float
    {
        $cached = EconomicDataCache::where('country_code', $countryCode)
            ->where('indicator', $indicator)
            ->orderByDesc('year')
            ->first();

        return $cached?->value;
    }

    public function calcInflationScore(float $inflation): float
    {
        return match(true) {
            $inflation > 15  => 95,
            $inflation > 10  => 80 + (($inflation - 10) / 5) * 15,
            $inflation > 5   => 50 + (($inflation - 5) / 5) * 30,
            $inflation > 2   => 20 + (($inflation - 2) / 3) * 30,
            $inflation >= 0  => ($inflation / 2) * 20,
            $inflation < -2  => 60, // deflation is also risky
            default          => 40,
        };
    }
}

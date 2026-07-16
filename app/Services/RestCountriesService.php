<?php

namespace App\Services;

use App\Models\Country;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RestCountriesService
{
    // Fetch detail satu negara dari restcountries.com
    public function getCountryDetail(string $code): ?array
    {
        $cacheKey = "restcountries_{$code}";

        return Cache::remember($cacheKey, now()->addHours(12), function () use ($code) {
            try {
                $response = Http::timeout(10)
                    ->get("https://restcountries.com/v3.1/alpha/{$code}");

                if ($response->successful()) {
                    $data = $response->json();
                    $c    = $data[0] ?? null;
                    if (!$c) return null;

                    // Ambil currency
                    $currencies = [];
                    foreach ($c['currencies'] ?? [] as $curCode => $cur) {
                        $currencies[$curCode] = [
                            'name'   => $cur['name'] ?? $curCode,
                            'symbol' => $cur['symbol'] ?? '',
                        ];
                    }

                    // Ambil languages
                    $languages = array_values($c['languages'] ?? []);

                    // Capital
                    $capital = $c['capital'][0] ?? null;

                    // latlng
                    $latlng = $c['latlng'] ?? [0, 0];

                    return [
                        'name'          => $c['name']['common'] ?? '',
                        'official_name' => $c['name']['official'] ?? '',
                        'code'          => strtoupper($code),
                        'region'        => $c['region'] ?? '',
                        'subregion'     => $c['subregion'] ?? '',
                        'capital'       => $capital,
                        'population'    => $c['population'] ?? 0,
                        'area'          => $c['area'] ?? 0,
                        'lat'           => $latlng[0] ?? 0,
                        'lng'           => $latlng[1] ?? 0,
                        'flag_url'      => $c['flags']['svg'] ?? $c['flags']['png'] ?? '',
                        'flag_alt'      => $c['flags']['alt'] ?? '',
                        'currencies'    => $currencies,
                        'languages'     => $languages,
                        'timezones'     => $c['timezones'] ?? [],
                        'borders'       => $c['borders'] ?? [],
                        'calling_code'  => $c['idd']['root'] ?? '',
                        'tld'           => $c['tld'][0] ?? '',
                        'independent'   => $c['independent'] ?? true,
                        'un_member'     => $c['unMember'] ?? true,
                        'google_maps'   => $c['maps']['googleMaps'] ?? '',
                    ];
                }
            } catch (\Exception $e) {
                // fallback ke data lokal
            }

            // Fallback: ambil dari database countries
            $local = Country::where('code', strtoupper($code))->first();
            if ($local) {
                return [
                    'name'       => $local->name,
                    'code'       => $local->code,
                    'region'     => $local->region,
                    'capital'    => $local->capital,
                    'population' => $local->population,
                    'lat'        => $local->lat,
                    'lng'        => $local->lng,
                    'flag_url'   => $local->flag_url,
                    'currencies' => [$local->currency_code => ['name' => $local->currency_name, 'symbol' => '']],
                    'languages'  => [],
                ];
            }

            return null;
        });
    }

    // Fetch semua negara monitored dan update database
    public function syncCountries(): array
    {
        $countries = Country::all();
        $updated   = [];
        $failed    = [];

        foreach ($countries as $country) {
            $detail = $this->getCountryDetail($country->code);
            if ($detail) {
                $country->update([
                    'name'          => $detail['name']       ?? $country->name,
                    'region'        => $detail['region']     ?? $country->region,
                    'capital'       => $detail['capital']    ?? $country->capital,
                    'population'    => $detail['population'] ?? $country->population,
                    'lat'           => $detail['lat']        ?? $country->lat,
                    'lng'           => $detail['lng']        ?? $country->lng,
                    'flag_url'      => $detail['flag_url']   ?? $country->flag_url,
                ]);
                $updated[] = $country->code;
            } else {
                $failed[] = $country->code;
            }
        }

        return ['updated' => $updated, 'failed' => $failed];
    }

    // Fetch semua negara sekaligus (untuk dropdown / list)
    public function getAllByRegion(string $region): array
    {
        try {
            $response = Http::timeout(10)
                ->get("https://restcountries.com/v3.1/region/{$region}");

            if ($response->successful()) {
                return collect($response->json())->map(fn($c) => [
                    'name'     => $c['name']['common'] ?? '',
                    'code'     => $c['cca2'] ?? '',
                    'flag_url' => $c['flags']['svg'] ?? '',
                    'region'   => $c['region'] ?? '',
                    'capital'  => $c['capital'][0] ?? '',
                ])->toArray();
            }
        } catch (\Exception $e) {}

        return [];
    }
}

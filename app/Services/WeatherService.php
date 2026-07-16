<?php

namespace App\Services;

use App\Models\WeatherCache;
use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getWeather(string $countryCode, float $lat, float $lng): array
    {
        // Return cached if < 1 hour old
        $cached = WeatherCache::where('country_code', $countryCode)
            ->where('cached_at', '>=', now()->subHour())
            ->first();

        if ($cached) {
            return $cached->toArray();
        }

        try {
            $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude'       => $lat,
                'longitude'      => $lng,
                'current'        => 'temperature_2m,precipitation,wind_speed_10m,weather_code',
                'forecast_days'  => 1,
            ]);

            if ($response->successful()) {
                $data    = $response->json();
                $current = $data['current'] ?? [];

                $temp      = $current['temperature_2m'] ?? 0;
                $rain      = $current['precipitation'] ?? 0;
                $wind      = $current['wind_speed_10m'] ?? 0;
                $wCode     = $current['weather_code'] ?? 0;
                $condition = $this->decodeWeatherCode($wCode);
                $stormRisk = $this->calcStormRisk($wind, $rain, $wCode);

                WeatherCache::where('country_code', $countryCode)->delete();
                $record = WeatherCache::create([
                    'country_code'     => $countryCode,
                    'temperature'      => $temp,
                    'rainfall'         => $rain,
                    'wind_speed'       => $wind,
                    'weather_condition'=> $condition,
                    'storm_risk'       => $stormRisk,
                    'cached_at'        => now(),
                ]);

                return $record->toArray();
            }
        } catch (\Exception $e) {
            // fall through to fallback
        }

        // Fallback dummy
        return [
            'country_code'      => $countryCode,
            'temperature'       => 25,
            'rainfall'          => 0,
            'wind_speed'        => 10,
            'weather_condition' => 'Clear',
            'storm_risk'        => 'low',
        ];
    }

    private function decodeWeatherCode(int $code): string
    {
        return match(true) {
            $code === 0             => 'Clear Sky',
            in_array($code, [1,2,3])=> 'Partly Cloudy',
            in_array($code, [45,48])=> 'Foggy',
            in_array($code, [51,53,55])    => 'Drizzle',
            in_array($code, [61,63,65])    => 'Rain',
            in_array($code, [71,73,75])    => 'Snow',
            in_array($code, [80,81,82])    => 'Heavy Rain',
            in_array($code, [95,96,99])    => 'Thunderstorm',
            default                        => 'Unknown',
        };
    }

    private function calcStormRisk(float $wind, float $rain, int $code): string
    {
        if ($wind >= 60 || in_array($code, [95, 96, 99])) return 'high';
        if ($wind >= 35 || $rain >= 10)                   return 'medium';
        return 'low';
    }

    public function calcWeatherScore(array $weather): float
    {
        $wind  = $weather['wind_speed'] ?? 0;
        $rain  = $weather['rainfall']   ?? 0;
        $storm = $weather['storm_risk'] ?? 'low';

        $score = 0;
        // Wind component (0-60)
        $score += match(true) {
            $wind >= 60 => 60,
            $wind >= 40 => 40 + (($wind - 40) / 20) * 20,
            $wind >= 20 => 20 + (($wind - 20) / 20) * 20,
            default     => ($wind / 20) * 20,
        };
        // Storm bonus (0-20)
        $score += match($storm) {
            'high'   => 20,
            'medium' => 10,
            default  => 0,
        };
        // Rain component (0-20)
        $score += min(20, $rain * 2);

        return min(100, round($score, 2));
    }
}

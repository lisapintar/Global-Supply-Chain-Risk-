<?php

namespace App\Services;

use App\Models\Country;
use App\Models\RiskScore;
use App\Models\RiskAlert;

class RiskScoringService
{
    public function __construct(
        private WeatherService     $weather,
        private WorldBankService   $worldBank,
        private ExchangeRateService $exchange,
        private NewsService        $news,
        private SentimentService   $sentiment,
    ) {}

    public function calculate(string $countryCode): array
    {
        $country = Country::where('code', $countryCode)->firstOrFail();

        // 1. Weather score
        $weatherData  = $this->weather->getWeather($countryCode, $country->lat, $country->lng);
        $weatherScore = $this->weather->calcWeatherScore($weatherData);

        // 2. Inflation score
        $inflation      = $this->worldBank->getLatestValue($countryCode, 'inflation') ?? 3.0;
        // Fetch fresh if not cached
        if ($inflation === null) {
            $econData  = $this->worldBank->getEconomicData($countryCode);
            $inflation = $econData['inflation'][0]['value'] ?? 3.0;
        }
        $inflationScore = $this->worldBank->calcInflationScore((float) $inflation);

        // 3. Currency score
        $currencyCode = $country->currency_code ?? 'USD';
        $rates        = $this->exchange->getRates('USD');
        $currentRate  = $rates[$currencyCode] ?? 1.0;
        $currencyScore = $this->exchange->calcCurrencyScore($currencyCode, $currentRate);

        // 4. News score
        $newsItems  = $this->news->getNews('supply chain trade logistics', 10);
        $newsScore  = $this->sentiment->calcNewsScore($newsItems);

        // 5. Weighted total (unique algorithm)
        // Weather=25%, Inflation=30%, Currency=15%, News=30%
        $totalScore = round(
            ($weatherScore  * 0.25) +
            ($inflationScore * 0.30) +
            ($currencyScore  * 0.15) +
            ($newsScore      * 0.30),
            2
        );

        $riskLevel = match(true) {
            $totalScore >= 76 => 'critical',
            $totalScore >= 51 => 'high',
            $totalScore >= 26 => 'medium',
            default           => 'low',
        };

        // Save to DB
        $riskScore = RiskScore::create([
            'country_code'   => $countryCode,
            'weather_score'  => $weatherScore,
            'inflation_score'=> $inflationScore,
            'currency_score' => $currencyScore,
            'news_score'     => $newsScore,
            'total_score'    => $totalScore,
            'risk_level'     => $riskLevel,
            'calculated_at'  => now(),
        ]);

        // Create alert if high/critical
        if (in_array($riskLevel, ['high', 'critical'])) {
            RiskAlert::create([
                'country_code' => $countryCode,
                'alert_type'   => 'risk_threshold',
                'message'      => "Risk level for {$country->name} is {$riskLevel} (score: {$totalScore})",
                'severity'     => $riskLevel,
                'is_read'      => false,
            ]);
        }

        return [
            'country'        => $country->name,
            'country_code'   => $countryCode,
            'weather_score'  => $weatherScore,
            'inflation_score'=> $inflationScore,
            'currency_score' => $currencyScore,
            'news_score'     => $newsScore,
            'total_score'    => $totalScore,
            'risk_level'     => $riskLevel,
            'weather_data'   => $weatherData,
            'inflation'      => $inflation,
            'currency_rate'  => $currentRate,
            'currency_code'  => $currencyCode,
        ];
    }
}

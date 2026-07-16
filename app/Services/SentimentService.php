<?php

namespace App\Services;

use App\Models\PositiveWord;
use App\Models\NegativeWord;

class SentimentService
{
    private ?array $positiveWords = null;
    private ?array $negativeWords = null;

    private function loadWords(): void
    {
        if ($this->positiveWords === null) {
            $this->positiveWords = PositiveWord::pluck('word')->map(fn($w) => strtolower($w))->toArray();
            $this->negativeWords = NegativeWord::pluck('word')->map(fn($w) => strtolower($w))->toArray();
        }
    }

    public function analyze(string $text): array
    {
        $this->loadWords();

        // Tokenize: lowercase, remove punctuation, split on whitespace
        $clean  = preg_replace('/[^a-zA-Z\s]/', ' ', strtolower($text));
        $tokens = array_filter(explode(' ', $clean));

        $positiveCount  = 0;
        $negativeCount  = 0;
        $positiveMatches = [];
        $negativeMatches = [];

        foreach ($tokens as $token) {
            $token = trim($token);
            if (empty($token)) continue;

            if (in_array($token, $this->positiveWords)) {
                $positiveCount++;
                $positiveMatches[] = $token;
            }
            if (in_array($token, $this->negativeWords)) {
                $negativeCount++;
                $negativeMatches[] = $token;
            }
        }

        $total = $positiveCount + $negativeCount;

        if ($total === 0) {
            $sentiment        = 'neutral';
            $positivePercent  = 0;
            $negativePercent  = 0;
        } else {
            $positivePercent = round(($positiveCount / $total) * 100, 1);
            $negativePercent = round(($negativeCount / $total) * 100, 1);

            if ($positiveCount > $negativeCount)        $sentiment = 'positive';
            elseif ($negativeCount > $positiveCount)    $sentiment = 'negative';
            else                                        $sentiment = 'neutral';
        }

        return [
            'sentiment'        => $sentiment,
            'positive_score'   => $positiveCount,
            'negative_score'   => $negativeCount,
            'positive_percent' => $positivePercent,
            'negative_percent' => $negativePercent,
            'positive_matches' => array_unique($positiveMatches),
            'negative_matches' => array_unique($negativeMatches),
        ];
    }

    public function calcNewsScore(array $newsItems): float
    {
        if (empty($newsItems)) return 40; // neutral-ish default

        $totalPos = 0;
        $totalNeg = 0;

        foreach ($newsItems as $item) {
            $totalPos += $item['positive_score'] ?? 0;
            $totalNeg += $item['negative_score'] ?? 0;
        }

        $total = $totalPos + $totalNeg;
        if ($total === 0) return 40;

        $negRatio = $totalNeg / $total;

        return match(true) {
            $negRatio >= 0.8 => 90,
            $negRatio >= 0.6 => 70,
            $negRatio >= 0.4 => 50,
            $negRatio >= 0.2 => 30,
            default          => 10,
        };
    }
}

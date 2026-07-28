<?php

namespace App\Services;

use App\Models\NewsCache;
use Illuminate\Support\Facades\Http;

class NewsService
{
    private SentimentService $sentiment;

    public function __construct(SentimentService $sentiment)
    {
        $this->sentiment = $sentiment;
    }

    public function getNews(string $topic = 'supply chain', int $limit = 20): array
    {
        // Cek cache — hanya pakai jika bukan demo data
        $cached = NewsCache::where('category', $topic)
            ->where('cached_at', '>=', now()->subMinutes(30))
            ->where('source', '!=', 'Demo Data')
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();

        if ($cached->count() >= 5) {
            return $cached->toArray();
        }

        $apiKey = config('services.gnews.key');

        if (!empty($apiKey) && $apiKey !== 'your_api_key_here') {
            try {
                $response = Http::timeout(20)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get('https://gnews.io/api/v4/search', [
                        'q'       => $topic,
                        'lang'    => 'en',
                        'max'     => $limit,
                        'token'   => $apiKey,
                    ]);

                if ($response->successful()) {
                    $data     = $response->json();
                    $articles = $data['articles'] ?? [];
                    if (!empty($articles)) {
                        return $this->processAndCache($articles, $topic);
                    }
                }
                \Illuminate\Support\Facades\Log::info('GNews response: ' . $response->status() . ' - ' . substr($response->body(), 0, 300));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('GNews error: ' . $e->getMessage());
            }
        }

        return $this->getDemoNews($topic);
    }

    private function processAndCache(array $articles, string $topic): array
    {
        NewsCache::where('category', $topic)->delete();
        $result = [];

        foreach ($articles as $article) {
            $text      = ($article['title'] ?? '') . ' ' . ($article['description'] ?? '');
            $sentiment = $this->sentiment->analyze($text);

            $record = NewsCache::create([
                'title'          => $article['title'] ?? 'No title',
                'description'    => $article['description'] ?? '',
                'url'            => $article['url'] ?? '#',
                'source'         => $article['source']['name'] ?? 'Unknown',
                'category'       => $topic,
                'sentiment'      => $sentiment['sentiment'],
                'positive_score' => $sentiment['positive_score'],
                'negative_score' => $sentiment['negative_score'],
                'published_at'   => isset($article['publishedAt']) ? \Carbon\Carbon::parse($article['publishedAt']) : now(),
                'cached_at'      => now(),
            ]);

            $result[] = $record->toArray();
        }

        return $result;
    }

    private function getDemoNews(string $topic): array
    {
        $demos = [
            ['title' => 'Global Supply Chain Shows Signs of Recovery', 'description' => 'Trade volumes increase as shipping routes stabilize and port congestion eases across major hubs.', 'sentiment' => 'positive'],
            ['title' => 'Inflation Pressures Threaten Logistics Costs', 'description' => 'Rising fuel prices and inflation create significant disruption and delay in global shipping networks.', 'sentiment' => 'negative'],
            ['title' => 'New Trade Agreement Boosts Asia Pacific Exports', 'description' => 'Partnership and cooperation lead to expansion of trade routes and economic growth across the region.', 'sentiment' => 'positive'],
            ['title' => 'Port Congestion Crisis Worsens at Major Terminals', 'description' => 'Blockade and shortage of containers cause collapse in delivery schedules at key ports.', 'sentiment' => 'negative'],
            ['title' => 'Currency Volatility Impacts Import Costs', 'description' => 'Exchange rate instability and deficit concerns create uncertainty for international trade deals.', 'sentiment' => 'negative'],
            ['title' => 'Shipping Companies Report Record Profits', 'description' => 'Growth in demand and surplus capacity lead to profit increases for major shipping carriers.', 'sentiment' => 'positive'],
            ['title' => 'Geopolitical Tensions Disrupt Trade Routes', 'description' => 'Conflict and sanctions threaten to increase risk and delay shipments through key maritime corridors.', 'sentiment' => 'negative'],
            ['title' => 'Technology Innovation Improves Supply Chain Resilience', 'description' => 'New innovations boost efficiency and progress in tracking and managing global logistics operations.', 'sentiment' => 'positive'],
        ];

        $result = [];
        NewsCache::where('category', $topic)->delete();

        foreach ($demos as $demo) {
            $text      = $demo['title'] . ' ' . $demo['description'];
            $sentiment = $this->sentiment->analyze($text);

            $record = NewsCache::create([
                'title'          => $demo['title'],
                'description'    => $demo['description'],
                'url'            => '#',
                'source'         => 'Demo Data',
                'category'       => $topic,
                'sentiment'      => $sentiment['sentiment'],
                'positive_score' => $sentiment['positive_score'],
                'negative_score' => $sentiment['negative_score'],
                'published_at'   => now()->subHours(rand(1, 48)),
                'cached_at'      => now(),
            ]);
            $result[] = $record->toArray();
        }

        return $result;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\NewsCache;
use App\Services\NewsService;
use App\Services\SentimentService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private NewsService      $news,
        private SentimentService $sentiment,
    ) {}

    public function index()
    {
        $topics  = ['supply chain', 'trade', 'shipping', 'logistics', 'economy'];
        $news    = $this->news->getNews('supply chain', 20);
        $summary = $this->getSentimentSummary($news);

        return view('news.index', compact('news', 'topics', 'summary'));
    }

    public function fetchNews(Request $request)
    {
        $topic = $request->input('topic', 'supply chain');
        $news  = $this->news->getNews($topic, 20);
        $summary = $this->getSentimentSummary($news);

        return response()->json(['news' => $news, 'summary' => $summary]);
    }

    public function apiNews(Request $request)
    {
        $topic = $request->input('topic', 'supply chain');
        $news  = $this->news->getNews($topic, 20);
        return response()->json($news);
    }

    private function getSentimentSummary(array $news): array
    {
        $total    = count($news);
        $positive = count(array_filter($news, fn($n) => ($n['sentiment'] ?? '') === 'positive'));
        $negative = count(array_filter($news, fn($n) => ($n['sentiment'] ?? '') === 'negative'));
        $neutral  = $total - $positive - $negative;

        return [
            'total'            => $total,
            'positive'         => $positive,
            'negative'         => $negative,
            'neutral'          => $neutral,
            'positive_percent' => $total > 0 ? round($positive / $total * 100) : 0,
            'negative_percent' => $total > 0 ? round($negative / $total * 100) : 0,
            'neutral_percent'  => $total > 0 ? round($neutral  / $total * 100) : 0,
        ];
    }
}

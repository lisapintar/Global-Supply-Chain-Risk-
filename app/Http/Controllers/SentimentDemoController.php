<?php

namespace App\Http\Controllers;

use App\Models\PositiveWord;
use App\Models\NegativeWord;
use App\Models\NewsCache;
use App\Services\SentimentService;
use Illuminate\Http\Request;

class SentimentDemoController extends Controller
{
    public function __construct(private SentimentService $sentiment) {}

    public function index()
    {
        // Ambil kata-kata dari database
        $positiveWords = PositiveWord::orderBy('word')->get();
        $negativeWords = NegativeWord::orderBy('word')->get();

        // Contoh analisis dari berita yang ada di cache
        $recentNews = NewsCache::latest()->limit(5)->get();

        // Statistik keseluruhan
        $totalNews     = NewsCache::count();
        $totalPositive = NewsCache::where('sentiment', 'positive')->count();
        $totalNegative = NewsCache::where('sentiment', 'negative')->count();
        $totalNeutral  = NewsCache::where('sentiment', 'neutral')->count();

        $positivePercent = $totalNews > 0 ? round($totalPositive / $totalNews * 100) : 0;
        $negativePercent = $totalNews > 0 ? round($totalNegative / $totalNews * 100) : 0;
        $neutralPercent  = $totalNews > 0 ? round($totalNeutral  / $totalNews * 100) : 0;

        return view('sentiment.index', compact(
            'positiveWords', 'negativeWords', 'recentNews',
            'totalNews', 'totalPositive', 'totalNegative', 'totalNeutral',
            'positivePercent', 'negativePercent', 'neutralPercent'
        ));
    }

    // AJAX: analisis teks custom yang diinput user
    public function analyze(Request $request)
    {
        $request->validate(['text' => 'required|string|max:1000']);

        $text   = $request->input('text');
        $result = $this->sentiment->analyze($text);

        // Tokenize untuk tampilkan proses
        $clean  = preg_replace('/[^a-zA-Z\s]/', ' ', strtolower($text));
        $tokens = array_values(array_filter(explode(' ', $clean)));

        // Load words untuk highlight
        $posWords = PositiveWord::pluck('word')->map(fn($w) => strtolower($w))->toArray();
        $negWords = NegativeWord::pluck('word')->map(fn($w) => strtolower($w))->toArray();

        // Tandai setiap token
        $tokenized = array_map(function($token) use ($posWords, $negWords) {
            $t = trim($token);
            if (empty($t)) return null;
            $type = 'neutral';
            if (in_array($t, $posWords)) $type = 'positive';
            if (in_array($t, $negWords)) $type = 'negative';
            return ['word' => $t, 'type' => $type];
        }, $tokens);

        $tokenized = array_values(array_filter($tokenized));

        return response()->json([
            'text'             => $text,
            'tokens'           => $tokenized,
            'positive_score'   => $result['positive_score'],
            'negative_score'   => $result['negative_score'],
            'sentiment'        => $result['sentiment'],
            'positive_matches' => $result['positive_matches'],
            'negative_matches' => $result['negative_matches'],
            'positive_percent' => $result['positive_percent'],
            'negative_percent' => $result['negative_percent'],
        ]);
    }
}

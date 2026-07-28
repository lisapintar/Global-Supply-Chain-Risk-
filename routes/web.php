<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,    'showForm'])->name('login');
    Route::post('/login',   [LoginController::class,    'login']);
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout',  [LoginController::class, 'logoutGet'])->name('logout.get');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Countries
    Route::get('/countries',         [CountryController::class, 'index'])->name('countries.index');
    Route::get('/countries/search',  [CountryController::class, 'search'])->name('countries.search');
    Route::get('/countries/{code}',  [CountryController::class, 'show'])->name('countries.show');

    // Risk
    Route::get('/risk',                    [RiskController::class, 'index'])->name('risk.index');
    Route::post('/risk/calculate/{code}',  [RiskController::class, 'calculate'])->name('risk.calculate');

    // Weather
    Route::get('/weather',         [WeatherController::class, 'index'])->name('weather.index');
    Route::get('/weather/{code}',  [WeatherController::class, 'getWeather'])->name('weather.get');
    Route::get('/weather-all',     [WeatherController::class, 'allWeather'])->name('weather.all');

    // Currency
    Route::get('/currency',          [CurrencyController::class, 'index'])->name('currency.index');
    Route::get('/currency/rates',    [CurrencyController::class, 'getRates'])->name('currency.rates');
    Route::get('/currency/history',  [CurrencyController::class, 'getHistory'])->name('currency.history');

    // News
    Route::get('/news',        [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/fetch',  [NewsController::class, 'fetchNews'])->name('news.fetch');

    // Ports
    Route::get('/ports',        [PortController::class, 'index'])->name('ports.index');
    Route::get('/ports/search', [PortController::class, 'search'])->name('ports.search');

    // Watchlist
    Route::get('/watchlist',            [WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist',           [WatchlistController::class, 'store'])->name('watchlist.store');
    Route::delete('/watchlist/{code}',  [WatchlistController::class, 'destroy'])->name('watchlist.destroy');

    // Sentiment Analysis Demo
    Route::get('/sentiment',         [\App\Http\Controllers\SentimentDemoController::class, 'index'])->name('sentiment.index');
    Route::post('/sentiment/analyze',[\App\Http\Controllers\SentimentDemoController::class, 'analyze'])->name('sentiment.analyze');

    // Data Visualization
    Route::get('/visualization',                     [\App\Http\Controllers\DataVisualizationController::class, 'index'])->name('visualization.index');
    Route::get('/visualization/gdp/{code}',          [\App\Http\Controllers\DataVisualizationController::class, 'getGdpData'])->name('visualization.gdp');
    Route::get('/visualization/inflation/{code}',    [\App\Http\Controllers\DataVisualizationController::class, 'getInflationData'])->name('visualization.inflation');
    Route::get('/visualization/risk/{code}',         [\App\Http\Controllers\DataVisualizationController::class, 'getRiskData'])->name('visualization.risk');

    // Countries sync from REST Countries API
    Route::get('/countries/sync-api', [\App\Http\Controllers\CountryController::class, 'syncFromApi'])->name('countries.sync');

    // Comparison
    Route::get('/compare',   [ComparisonController::class, 'index'])->name('compare.index');
    Route::post('/compare',  [ComparisonController::class, 'compare'])->name('compare.do');

    // Articles
    Route::resource('articles', ArticleController::class);

    // Admin
    Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
        Route::get('/',                      [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users',                 [AdminController::class, 'users'])->name('users');
        Route::patch('/users/{user}/role',   [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::delete('/users/{user}',       [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/ports',                 [AdminController::class, 'ports'])->name('ports');
        Route::post('/ports',                [AdminController::class, 'storePort'])->name('ports.store');
        Route::delete('/ports/{port}',       [AdminController::class, 'deletePort'])->name('ports.delete');
        Route::post('/alerts/read',          [AdminController::class, 'markAlertRead'])->name('alerts.read');
    });
});

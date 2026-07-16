<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\WeatherController;

Route::get('/countries',        [CountryController::class, 'apiIndex']);
Route::get('/risk',             [RiskController::class,    'apiRisk']);
Route::get('/risk/{code}',      [RiskController::class,    'apiRiskByCode']);
Route::post('/risk/calculate/{code}', [RiskController::class, 'calculate']);
Route::get('/ports',            [PortController::class,    'apiPorts']);
Route::get('/news',             [NewsController::class,    'apiNews']);
Route::get('/currency',         [CurrencyController::class,'apiCurrency']);
Route::get('/weather/{code}',   [WeatherController::class, 'getWeather']);

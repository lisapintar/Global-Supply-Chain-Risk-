<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(private WeatherService $weather) {}

    public function index()
    {
        $countries = Country::all();
        return view('weather.index', compact('countries'));
    }

    public function getWeather(string $code)
    {
        $country = Country::where('code', strtoupper($code))->first();
        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        $data  = $this->weather->getWeather($country->code, $country->lat, $country->lng);
        $score = $this->weather->calcWeatherScore($data);

        return response()->json([
            'country'    => $country->name,
            'code'       => $country->code,
            'lat'        => $country->lat,
            'lng'        => $country->lng,
            'weather'    => $data,
            'risk_score' => $score,
        ]);
    }

    public function allWeather()
    {
        $countries = Country::all();
        $result    = [];

        foreach ($countries as $country) {
            $data     = $this->weather->getWeather($country->code, $country->lat, $country->lng);
            $result[] = [
                'code'       => $country->code,
                'name'       => $country->name,
                'lat'        => $country->lat,
                'lng'        => $country->lng,
                'weather'    => $data,
                'risk_score' => $this->weather->calcWeatherScore($data),
            ];
        }

        return response()->json($result);
    }
}

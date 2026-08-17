<?php

namespace App\Http\Controllers;

use App\Services\Api\WeatherApiService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function now(Request $request)
    {
        $weatherApi = new WeatherApiService();
        $method = 'current';
        $params = [
            'q' => 'Moscow,ru',
            'units' => 'metric',
            'lang' => 'ru'
        ];
//        $response = $weatherApi->request($method, $params);
        $response = $weatherApi->mockRequest();
        dd($response);
    }
}

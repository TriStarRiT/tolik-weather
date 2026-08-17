<?php

namespace App\Services\Api;

use app\Services\Api\Exceptions\StatusException;
use Illuminate\Support\Facades\Http;

class WeatherApiService
{
    private string $apiKey;

    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('weather.api_key');
        $this->baseUrl = $this->buildUrl(
            baseUrl: config('weather.api_url'),
            version: config('weather.api_version'));
    }

    private function buildUrl(string $baseUrl, string $version): string
    {
        return $baseUrl . '/' . $version . '/weather';
    }

    public function request(string $method, array $params)
    {
        $params['APPID'] = $this->apiKey;
//        dd($params);
        $response = Http::get($this->baseUrl, $params);
        $code = $response->getStatusCode();
        if ($code !== 200) {
//            StatusException::error($code, $response->body());
            //ToDo Доделать
            dd('error');
        }
        return json_decode($response->body());
    }

    public function mockRequest()
    {
        return [
            "coord" => [
                "lon" => 37.6156,
                "lat" => 55.7522,
            ],
            "weather" => [
                [
                    "id" => 804,
                    "main" => "Clouds",
                    "description" => "пасмурно",
                    "icon" => "04n",
                ],
            ],
            "base" => "stations",
            "main" => [
                "temp" => 17.78,
                "feels_like" => 17.26,
                "temp_min" => 16.24,
                "temp_max" => 17.97,
                "pressure" => 1006,
                "humidity" => 63,
                "sea_level" => 1006,
                "grnd_level" => 987,
            ],
            "visibility" => 10000,
            "wind" => [
                "speed" => 2.75,
                "deg" => 282,
                "gust" => 6.46,
            ],
            "clouds" => [
                "all" => 99,
            ],
            "dt" => 1786998571,
            "sys" => [
                "type" => 2,
                "id" => 2094500,
                "country" => "RU",
                "sunrise" => 1786932291,
                "sunset" => 1786986167,
            ],
            "timezone" => 10800,
            "id" => 524901,
            "name" => "Москва",
            "cod" => 200,
        ];
    }
}

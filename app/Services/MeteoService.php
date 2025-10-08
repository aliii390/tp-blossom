<?php

namespace App\Services;

use App\Interfaces\MeteoServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MeteoService implements MeteoServiceInterface
{
    protected $apiUrl = 'https://api.weatherapi.com/v1/forecast.json';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('WEATHER_API_KEY');
    }

    /**
     * Recup la meteo pour une ville donnée
     * @param string $city
     * @param int $daysForWeatherService
     * @return array
     */
    public function getMeteo(string $ville, int $jourPourServiceMeteo): array
    {
        $cacheKey = "weather_forecast_{$ville}";

        
        if (Cache::has($cacheKey)) {
             Log::info("la méteo de  {$ville}  récup du cache");
            return Cache::get($cacheKey);
        }

        
        Log::info("meteo de  {$ville} recup depuis l api");
        $response = Http::get($this->apiUrl, [
            'key' => $this->apiKey,
            'q' => $ville,
            'days' => $jourPourServiceMeteo,
            'aqi' => 'no',
            'alerts' => 'no'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $forecastDays = $data['forecast']['forecastday'];

            // Extract only the data we need
            $reorganizedData = [];
            foreach ($forecastDays as $day) {
                $reorganizedData[] = [
                    'avghumidity' => $day['day']['avghumidity'],
                ];
            }

            // Cache the data for future requests
            Cache::put($cacheKey, $reorganizedData, now()->addHours(2));
            // Log::info("Weather data for {$city} cached.");
            return $reorganizedData;
        }

        Log::error("on trouve pas la meteo pour cette ville {$ville}");
        return [];
    }
}
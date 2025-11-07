<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeoService
{
    public function __construct(private HttpClientInterface $client) {}

    public function getCityFromCoordinates(float $lat, float $lon): ?string
    {
        $url = "https://nominatim.openstreetmap.org/reverse?lat=$lat&lon=$lon&format=json";

        $response = $this->client->request('GET', $url, [
            'headers' => ['User-Agent' => 'SymfonyGeoApp']
        ]);

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        $data = $response->toArray();

        return $data['address']['city'] ?? $data['address']['town'] ?? $data['address']['village'] ?? null;
    }




    public function getCoordinatesFromCity(string $city): ?array
{
    $url = 'https://nominatim.openstreetmap.org/search';
    
    $response = $this->client->request('GET', $url, [
        'query' => [
            'q' => $city,
            'format' => 'json',
            'limit' => 1,
        ],
        'headers' => ['User-Agent' => 'SymfonyGeoApp']
    ]);

    if ($response->getStatusCode() !== 200) {
        return null;
    }

    $data = $response->toArray();

    if (!isset($data[0])) {
        return null;
    }

    return [
        'latitude' => (float) $data[0]['lat'],
        'longitude' => (float) $data[0]['lon'],
    ];
}

}

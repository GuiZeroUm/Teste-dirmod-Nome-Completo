<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CambioService
{
    private const BASE_URL = 'https://api.fastforex.io';

    public function obterCotacaoParaBrl(string $moedaOriginal): ?float
    {
        $apiKey = config('services.fastforex.api_key');
        if (empty($apiKey)) {
            return null;
        }

        $response = Http::timeout(10)
            ->withHeaders(['X-API-Key' => $apiKey])
            ->get(self::BASE_URL . '/fetch-one', [
                'from' => strtoupper($moedaOriginal),
                'to' => 'BRL',
            ]);

        if (!$response->successful()) {
            return null;
        }

        $data = $response->json();
        if (!is_array($data)) {
            return null;
        }

        $rate = $data['result']['BRL'] ?? $data['rate'] ?? null;
        if ($rate === null || !is_numeric($rate) || (float) $rate <= 0) {
            return null;
        }

        return (float) $rate;
    }
}

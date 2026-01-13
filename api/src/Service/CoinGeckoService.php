<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class CoinGeckoService
{
    private const API_BASE_URL = 'https://api.coingecko.com/api/v3';
    private const POPULAR_COINS = ['bitcoin', 'ethereum', 'binancecoin', 'ripple', 'cardano', 'solana', 'polkadot', 'dogecoin'];

    public function __construct(
        private readonly HttpClientInterface $httpClient
    ) {
    }

    public function getPopularCryptos(): array
    {
        $ids = implode(',', self::POPULAR_COINS);

        try {
            $response = $this->httpClient->request('GET', self::API_BASE_URL . '/coins/markets', [
                'query' => [
                    'vs_currency' => 'usd',
                    'ids' => $ids,
                    'order' => 'market_cap_desc',
                    'per_page' => 100,
                    'page' => 1,
                    'sparkline' => false,
                    'price_change_percentage' => '24h'
                ]
            ]);

            $data = $response->toArray();

            return array_map(function ($coin) {
                return [
                    'symbol' => strtoupper($coin['symbol']),
                    'name' => $coin['name'],
                    'price' => $coin['current_price'] ?? 0,
                    'change' => $coin['price_change_percentage_24h'] ?? 0
                ];
            }, $data);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getCryptoBySymbol(string $symbol): ?array
    {
        $symbol = strtolower($symbol);
        $coinId = $this->getCoinIdFromSymbol($symbol);

        if (!$coinId) {
            return null;
        }

        try {
            $response = $this->httpClient->request('GET', self::API_BASE_URL . '/coins/markets', [
                'query' => [
                    'vs_currency' => 'usd',
                    'ids' => $coinId,
                    'price_change_percentage' => '24h'
                ]
            ]);

            $data = $response->toArray();

            if (empty($data)) {
                return null;
            }

            $coin = $data[0];

            return [
                'symbol' => strtoupper($coin['symbol']),
                'name' => $coin['name'],
                'price' => $coin['current_price'] ?? 0,
                'change' => $coin['price_change_percentage_24h'] ?? 0
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getCryptoById(string $coinId): ?array
    {
        try {
            $response = $this->httpClient->request('GET', self::API_BASE_URL . '/coins/markets', [
                'query' => [
                    'vs_currency' => 'usd',
                    'ids' => strtolower($coinId),
                    'price_change_percentage' => '24h'
                ]
            ]);

            $data = $response->toArray();

            if (empty($data)) {
                return null;
            }

            $coin = $data[0];

            return [
                'symbol' => strtoupper($coin['symbol']),
                'name' => $coin['name'],
                'price' => $coin['current_price'] ?? 0,
                'change' => $coin['price_change_percentage_24h'] ?? 0
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getCryptoByName(string $name): ?array
    {
        $name = trim($name);

        try {
            // Use CoinGecko's search endpoint
            $response = $this->httpClient->request('GET', self::API_BASE_URL . '/search', [
                'query' => [
                    'query' => $name
                ]
            ]);

            $data = $response->toArray();

            if (!isset($data['coins']) || empty($data['coins'])) {
                return null;
            }

            // Try exact name match first
            $coinId = null;
            foreach ($data['coins'] as $coin) {
                if (strtolower($coin['name']) === strtolower($name)) {
                    $coinId = $coin['id'];
                    break;
                }
            }

            // If no exact match, use the first result
            if (!$coinId) {
                $coinId = $data['coins'][0]['id'];
            }

            // Fetch detailed market data for the coin
            return $this->getCryptoById($coinId);
        } catch (\Exception $e) {
            return null;
        }
    }

    private function getCoinIdFromSymbol(string $symbol): ?string
    {
        $symbol = strtolower($symbol);

        try {
            // Search CoinGecko's coin list for matching symbol
            $response = $this->httpClient->request('GET', self::API_BASE_URL . '/coins/list');
            $coinsList = $response->toArray();

            // Find the first coin matching the symbol
            foreach ($coinsList as $coin) {
                if (strtolower($coin['symbol']) === $symbol) {
                    return $coin['id'];
                }
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    }
}

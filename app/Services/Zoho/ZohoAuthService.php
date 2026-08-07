<?php

namespace App\Services\Zoho;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ZohoAuthService
{
    private const CACHE_KEY = 'zoho.access_token';
    private const API_DOMAIN_CACHE_KEY = 'zoho.api_domain';

    public function getAccessToken(): string
    {
        return Cache::remember(
            self::CACHE_KEY,
            $this->tokenTtl(),
            fn () => $this->refreshAccessToken(),
        );
    }

    public function refreshAccessToken(): string
    {
        $clientId = config('services.zoho.client_id');
        $clientSecret = config('services.zoho.client_secret');
        $refreshToken = config('services.zoho.refresh_token');
        $accountsBaseUrl = rtrim((string) config('services.zoho.accounts_base_url'), '/');

        if (! $clientId || ! $clientSecret || ! $refreshToken || ! $accountsBaseUrl) {
            throw new RuntimeException('Zoho OAuth credentials are not configured.');
        }

        try {
            $response = Http::asForm()
                ->post("{$accountsBaseUrl}/oauth/v2/token", [
                    'refresh_token' => $refreshToken,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'grant_type' => 'refresh_token',
                ]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Failed to connect to Zoho OAuth endpoint.', 0, $exception);
        }

        if (! $response->successful()) {
            throw new RuntimeException(sprintf(
                'Zoho token refresh failed: %s',
                $response->body(),
            ));
        }

        $data = $response->json();
        $accessToken = $data['access_token'] ?? null;
        $apiDomain = $data['api_domain'] ?? null;

        if (! $accessToken) {
            throw new RuntimeException('Zoho token refresh response did not include an access token.');
        }

        Cache::put(self::CACHE_KEY, $accessToken, $this->tokenTtl($data));

        if (is_string($apiDomain) && $apiDomain !== '') {
            Cache::put(self::API_DOMAIN_CACHE_KEY, rtrim($apiDomain, '/'), $this->tokenTtl($data));
        }

        return $accessToken;
    }

    public function forgetAccessToken(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::API_DOMAIN_CACHE_KEY);
    }

    public function getApiBaseUrl(): string
    {
        $cachedApiDomain = Cache::get(self::API_DOMAIN_CACHE_KEY);

        if (is_string($cachedApiDomain) && $cachedApiDomain !== '') {
            return $cachedApiDomain;
        }

        return rtrim((string) config('services.zoho.api_base_url'), '/');
    }

    private function tokenTtl(?array $response = null): int
    {
        $expiresIn = (int) ($response['expires_in'] ?? $response['expires_in_seconds'] ?? 3600);
        $ttl = $expiresIn - 300;

        return $ttl > 60 ? $ttl : 60;
    }
}
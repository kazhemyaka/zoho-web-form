<?php

namespace App\Services\Zoho;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ZohoCrmService
{
    public function __construct(
        private readonly ZohoAuthService $zohoAuthService,
    ) {
    }

    public function createAccount(array $data): array
    {
        return $this->postToModule('Accounts', $data);
    }

    public function createDeal(array $data): array
    {
        return $this->postToModule('Deals', $data);
    }

    public function createAccountAndDeal(array $accountData, array $dealData): array
    {
        $accountResponse = $this->createAccount($accountData);
        $accountId = $this->extractCreatedRecordId($accountResponse, 'Account');

        $dealData['Account_Name'] = [
            'id' => $accountId,
        ];

        $dealResponse = $this->createDeal($dealData);
        $dealId = $this->extractCreatedRecordId($dealResponse, 'Deal');

        return [
            'account' => $accountResponse,
            'deal' => $dealResponse,
            'account_id' => $accountId,
            'deal_id' => $dealId,
        ];
    }

    private function postToModule(string $module, array $data): array
    {
        $response = $this->sendCreateRequest($module, $data);

        if ($response->successful()) {
            return $response->json();
        }

        if ($response->status() === 401) {
            $this->zohoAuthService->forgetAccessToken();
            $response = $this->sendCreateRequest($module, $data, true);

            if ($response->successful()) {
                return $response->json();
            }
        }

        throw new RuntimeException(sprintf(
            'Zoho CRM %s creation failed (status %s): %s',
            strtolower($module),
            $response->status(),
            $this->formatFailurePayload($response),
        ));
    }

    private function sendCreateRequest(string $module, array $data, bool $forceTokenRefresh = false)
    {
        if ($forceTokenRefresh) {
            $this->zohoAuthService->refreshAccessToken();
        }

        $accessToken = $this->zohoAuthService->getAccessToken();
        $apiBaseUrl = $this->zohoAuthService->getApiBaseUrl();

        if ($apiBaseUrl === '') {
            throw new RuntimeException('Zoho API base URL is not configured.');
        }

        return Http::withHeaders([
            'Authorization' => "Zoho-oauthtoken {$accessToken}",
        ])
            ->acceptJson()
            ->asJson()
            ->post("{$apiBaseUrl}/crm/v2/{$module}", [
                'data' => [$data],
            ]);
    }

    private function extractCreatedRecordId(array $response, string $recordLabel): string
    {
        $details = $response['data'][0]['details'] ?? null;

        if (! is_array($details) || ! isset($details['id']) || $details['id'] === '') {
            throw new RuntimeException("Zoho {$recordLabel} creation response did not include a record id.");
        }

        return (string) $details['id'];
    }

    private function formatFailurePayload($response): string
    {
        $json = $response->json();

        if (is_array($json) && $json !== []) {
            return json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: $response->body();
        }

        $body = trim((string) $response->body());

        if ($response->status() === 401) {
            return $body !== ''
                ? $body
                : 'Unauthorized response from Zoho. Check the access token, refresh token scopes, and the api_domain returned by Zoho.';
        }

        return $body !== '' ? $body : '[empty response body]';
    }
}
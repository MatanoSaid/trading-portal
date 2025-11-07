<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected ?string $baseUrl;
    protected ?string $consumerKey;
    protected ?string $consumerSecret;
    protected ?string $shortCode;
    protected ?string $passkey;
    protected ?string $callbackUrl;

    public function __construct()
    {
        $this->baseUrl        = config('mpesa.base_url');
        $this->consumerKey    = config('mpesa.consumer_key');
        $this->consumerSecret = config('mpesa.consumer_secret');
        $this->shortCode      = config('mpesa.short_code'); // ✅ fixed key
        $this->passkey        = config('mpesa.passkey');
        $this->callbackUrl    = config('mpesa.callback_url');
    }

    public function getAccessToken(): string
    {
        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get($this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials');

        if (!$response->successful() || !isset($response['access_token'])) {
            Log::error('Failed to get M-Pesa access token', $response->json());
            throw new \Exception('Could not retrieve M-Pesa access token.');
        }

        return $response['access_token'];
    }

    public function stkPush(string $phone, int $amount, string $accountRef = 'FILAMENTPAY')
    {
        $timestamp = now()->format('YmdHis');
        $password  = base64_encode($this->shortCode . $this->passkey . $timestamp);

        $response = Http::withToken($this->getAccessToken())
            ->acceptJson()
            ->timeout(30)
            ->post($this->baseUrl . '/mpesa/stkpush/v1/processrequest', [
                "BusinessShortCode" => (int) $this->shortCode,
                "Password"          => $password,
                "Timestamp"         => $timestamp,
                "TransactionType"   => "CustomerPayBillOnline",
                "Amount"            => (int) $amount,
                "PartyA"            => (int) $phone,
                "PartyB"            => (int) $this->shortCode,
                "PhoneNumber"       => (int) $phone,
                "CallBackURL"       => $this->callbackUrl,
                "AccountReference"  => substr($accountRef, 0, 12),
                "TransactionDesc"   => "Payment for services",
            ]);

        Log::info('M-Pesa STK Push Request:', [
            'payload' => [
                "BusinessShortCode" => $this->shortCode,
                "PhoneNumber"       => $phone,
                "Amount"            => $amount,
                "CallBackURL"       => $this->callbackUrl,
                "AccountReference"  => $accountRef,
            ],
            'response' => $response->json(),
        ]);

        if (!$response->successful()) {
            Log::error('M-Pesa STK Push Failed', $response->json());
            throw new \Exception('STK Push request failed: ' . ($response['errorMessage'] ?? 'Unknown error'));
        }

        return $response->json();
    }
}

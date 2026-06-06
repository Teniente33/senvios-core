<?php

namespace App\Carriers\ZR;

use Illuminate\Support\Facades\Http;

class ZRClient
{
    protected string $baseUrl;

    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl =
            config(
                'carriers.zr.base_url'
            );

        $this->apiKey =
            app()
                ->make(
                    \App\Services\CarrierCredentialService::class
                )
                ->getZRApiKey();
    }

    public function post(
        string $endpoint,
        array $payload
    )
    {
        return Http::timeout(30)

            ->withHeaders([
                'Authorization' =>
                    'Bearer '.$this->apiKey,

                'Content-Type' =>
                    'application/json',
            ])

            ->post(
                $this->baseUrl.$endpoint,
                $payload
            );
    }

    public function get(
        string $endpoint
    )
    {
        return Http::timeout(30)

            ->withHeaders([
                'Authorization' =>
                    'Bearer '.$this->apiKey,
            ])

            ->get(
                $this->baseUrl.$endpoint
            );
    }
}

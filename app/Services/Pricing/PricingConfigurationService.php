<?php

namespace App\Services\Pricing;

class PricingConfigurationService
{
    public function resolve(
        string $provider,
        string $carrier
    ): array {

        $provider =
            strtolower($provider);

        $carrier =
            strtolower($carrier);

        /*
        |--------------------------------------------------------------------------
        | Courier Parcel
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $carrier,
                [
                    'fedex',
                    'dhl',
                    'ups',
                    'estafeta',
                    'paquetexpress'
                ]
            )
        ) {

            return [

                'family'
                => 'courier_parcel',

                'factor'
                => 1.40,

                'rateTier'
                => 'C',

                'zone'
                => 'N/A',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Copa Courier
        |--------------------------------------------------------------------------
        */

        if (
            str_contains(
                $carrier,
                'copa'
            )
        ) {

            return [

                'family'
                => 'copa_courier',

                'factor'
                => 1.90,

                'rateTier'
                => 'C',

                'zone'
                => 'E',
            ];
        }

        return [

            'family'
            => 'default',

            'factor'
            => 1.50,

            'rateTier'
            => 'C',

            'zone'
            => 'N/A',
        ];
    }
}

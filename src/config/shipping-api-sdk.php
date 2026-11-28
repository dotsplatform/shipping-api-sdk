<?php

/**
 * Description of shipping-api-sdk.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

return [
    'shipping-server' => [
        'host' => env('RESOURCES_SHIPPING_EXTERNAL_HOST'),
        'token' => env('INTERNAL_GATEWAY_TOKEN', ''),
    ],
];

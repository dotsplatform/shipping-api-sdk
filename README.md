# shipping-api-sdk

SDK for the Dots `shipping` service (DEV-18970): carrier directories
(settlements, pickup points / postomats, streets), company and company-address
carrier settings, checkout options, delivery estimates and order shipments
(waybills). The first carrier is Nova Poshta (`nova_poshta`); `fake` exists on
non-production environments for QA.

## Installation

```bash
composer require dotsplatform/shipping-api-sdk
```

Environment variables (the config is auto-discovered, publish it with
`php artisan vendor:publish --tag=config` if needed):

```
RESOURCES_SHIPPING_EXTERNAL_HOST=https://shipping-lambda.dotsdev.live
INTERNAL_GATEWAY_TOKEN=...
```

The package provider binds `ShippingClient` to `ShippingHttpClient`. Tests can
bind `SuccessShippingStubClient` / `FailShippingStubClient` instead.

## Usage

```php
use Dotsplatform\ShippingApiSdk\Client\ShippingClient;
use Dotsplatform\ShippingApiSdk\DTO\Params\EstimateShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchPickupPointsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchSettlementsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\Entities\ShippingCarrier;
use Dotsplatform\ShippingApiSdk\Entities\ShippingDeliveryMode;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPickupPointType;

$settlements = $client->searchSettlements(ShippingCarrier::NOVA_POSHTA, SearchSettlementsParams::fromArray([
    'query' => 'київ',
    'limit' => 20,
]));
$settlement = $settlements[0];

// carrierData of the settlement goes back unchanged in the following calls
$pickupPoints = $client->searchPickupPoints(ShippingCarrier::NOVA_POSHTA, SearchPickupPointsParams::fromArray([
    'settlementId' => $settlement->getId(),
    'carrierData' => $settlement->getCarrierData(),
    'types' => [ShippingPickupPointType::POSTOMAT],
    'companyAddressId' => $companyAddressId, // hides postomats the company parcel does not fit
    'declaredValue' => 1250.0,
]));

$estimate = $client->estimate(EstimateShipmentParams::fromArray([
    'companyAddressId' => $companyAddressId,
    'carrier' => ShippingCarrier::NOVA_POSHTA,
    'deliveryMode' => ShippingDeliveryMode::POSTOMAT,
    'settlement' => ['id' => $settlement->getId(), 'carrierData' => $settlement->getCarrierData()],
    'declaredValue' => 1250.0,
]));

// Creates (or retries) the waybill. A carrier rejection is a normal result:
// status `submission_failed` with `lastError`, not an exception.
$shipment = $client->upsertOrderShipment($orderId, UpsertOrderShipmentParams::fromArray([
    'accountId' => $accountId,
    'companyId' => $companyId,
    'companyAddressId' => $companyAddressId,
    'orderNumber' => '12345',
    'carrier' => ShippingCarrier::NOVA_POSHTA,
    'deliveryMode' => ShippingDeliveryMode::POSTOMAT,
    'destination' => [
        'settlement' => ['id' => $settlement->getId(), 'name' => $settlement->getName(), 'label' => $settlement->getLabel(), 'carrierData' => $settlement->getCarrierData()],
        'pickupPoint' => ['id' => $pickupPoints[0]->getId(), 'number' => $pickupPoints[0]->getNumber(), 'type' => $pickupPoints[0]->getType(), 'name' => $pickupPoints[0]->getName()],
    ],
    'recipient' => ['lastName' => 'Шевченко', 'firstName' => 'Тарас', 'phone' => '380631234567'],
    'declaredValue' => 1250.0,
]));

$shipment = $client->findOrderShipment($orderId);        // null when the order has no shipment
$shipment = $client->findOrderShipment($orderId, true);  // + raw carrier response (monitoring only)
```

Errors (transport failures and every HTTP status >= 400) throw
`ShippingApiException` with the service error code (`getErrorCode()`:
`unsupported_carrier`, `not_found`, `settings_incomplete`, `carrier_error`,
`validation_failed`), the HTTP status and the validation errors. A rejected
carrier API key on `storeCompanyCarrierSettings` throws
`ShippingInvalidCredentialsException`.

## Development

```bash
composer install
composer init-pre-commit
vendor/bin/phpunit
vendor/bin/phpstan analyse --memory-limit=2G
vendor/bin/php-cs-fixer fix
```

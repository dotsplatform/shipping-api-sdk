<?php

/**
 * Description of SuccessShippingStubClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Client;

use Dotsplatform\ShippingApiSdk\DTO\Params\EstimateShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchPickupPointsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchSettlementsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchStreetsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\StoreCompanyAddressCarrierSettingsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\StoreCompanyCarrierSettingsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Response\AvailableCarrier;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyAddressCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\Shipment;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentEstimate;
use Dotsplatform\ShippingApiSdk\Entities\ShippingCarrier;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;
use Dotsplatform\ShippingApiSdk\Entities\ShippingShipmentStatus;

class SuccessShippingStubClient implements ShippingClient
{
    public const string STUB_SHIPMENT_ID = '019a0000-0000-7000-8000-000000000001';

    public const string STUB_TRACKING_NUMBER = '20450000000000';

    public const float STUB_DELIVERY_COST = 85.0;

    public const string STUB_CURRENCY = 'UAH';

    public function getAvailableCarriers(): array
    {
        return [
            AvailableCarrier::fromArray([
                'code' => ShippingCarrier::NOVA_POSHTA,
                'requiresCredentials' => true,
            ]),
        ];
    }

    public function searchSettlements(string $carrier, SearchSettlementsParams $params): array
    {
        return [];
    }

    public function searchPickupPoints(string $carrier, SearchPickupPointsParams $params): array
    {
        return [];
    }

    public function searchStreets(string $carrier, SearchStreetsParams $params): array
    {
        return [];
    }

    public function findCompanyCarrierSettings(string $companyId, string $carrier): CompanyCarrierSettings
    {
        return CompanyCarrierSettings::fromArray([
            'companyId' => $companyId,
            'carrier' => $carrier,
        ]);
    }

    public function storeCompanyCarrierSettings(
        string $companyId,
        string $carrier,
        StoreCompanyCarrierSettingsParams $params,
    ): CompanyCarrierSettings {
        $parcel = $params->getParcel();

        return CompanyCarrierSettings::fromArray([
            'accountId' => $params->getAccountId(),
            'companyId' => $companyId,
            'carrier' => $carrier,
            'enabled' => $params->isEnabled(),
            'testMode' => $params->isTestMode(),
            'hasCredentials' => $params->getApiKey() !== null,
            'senderOptions' => $params->getSenderOptions(),
            'payerType' => $params->getPayerType(),
            'paymentControlEnabled' => $params->isPaymentControlEnabled(),
            'parcel' => $parcel?->toArray(),
            'sendCutoffHour' => $params->getSendCutoffHour(),
        ]);
    }

    public function findCompanySenderOptions(string $companyId, string $carrier): array
    {
        return [];
    }

    public function findCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
    ): CompanyAddressCarrierSettings {
        return CompanyAddressCarrierSettings::fromArray([
            'companyAddressId' => $companyAddressId,
            'carrier' => $carrier,
        ]);
    }

    public function storeCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
        StoreCompanyAddressCarrierSettingsParams $params,
    ): CompanyAddressCarrierSettings {
        $senderPoint = $params->getSenderPoint();

        return CompanyAddressCarrierSettings::fromArray([
            'accountId' => $params->getAccountId(),
            'companyId' => $params->getCompanyId(),
            'companyAddressId' => $companyAddressId,
            'carrier' => $carrier,
            'enabled' => $params->isEnabled(),
            'deliveryModes' => $params->getDeliveryModes(),
            'senderPoint' => $senderPoint?->toArray(),
        ]);
    }

    public function findCompanyAddressCheckoutOptions(string $companyAddressId): array
    {
        return [];
    }

    public function estimate(EstimateShipmentParams $params): ShipmentEstimate
    {
        return ShipmentEstimate::fromArray([
            'cost' => self::STUB_DELIVERY_COST,
            'currency' => self::STUB_CURRENCY,
            'payerType' => ShippingPayerType::RECIPIENT,
        ]);
    }

    public function upsertOrderShipment(string $orderId, UpsertOrderShipmentParams $params): Shipment
    {
        return Shipment::fromArray([
            'id' => self::STUB_SHIPMENT_ID,
            'orderId' => $orderId,
            'carrier' => $params->getCarrier(),
            'deliveryMode' => $params->getDeliveryMode(),
            'status' => ShippingShipmentStatus::CREATED,
            'trackingNumber' => self::STUB_TRACKING_NUMBER,
            'deliveryCost' => self::STUB_DELIVERY_COST,
        ]);
    }

    public function findOrderShipment(string $orderId, bool $withCarrierResponse = false): ?Shipment
    {
        return null;
    }

    public function cancelOrderShipment(string $orderId): ?Shipment
    {
        return Shipment::fromArray([
            'id' => self::STUB_SHIPMENT_ID,
            'orderId' => $orderId,
            'status' => ShippingShipmentStatus::CANCELLED,
        ]);
    }
}

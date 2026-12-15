<?php

/**
 * Description of FailShippingStubClient.php.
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
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyAddressCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\Shipment;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentEstimate;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentRegister;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentUpdateResult;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShippingDocumentFile;
use Dotsplatform\ShippingApiSdk\Entities\ShippingApiErrorCode;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyIntegrationCheck;

class FailShippingStubClient implements ShippingClient
{
    private const int BAD_GATEWAY_HTTP_STATUS = 502;

    public function getAvailableCarriers(): array
    {
        $this->fail();
    }

    public function searchSettlements(string $carrier, SearchSettlementsParams $params): array
    {
        $this->fail();
    }

    public function searchPickupPoints(string $carrier, SearchPickupPointsParams $params): array
    {
        $this->fail();
    }

    public function searchStreets(string $carrier, SearchStreetsParams $params): array
    {
        $this->fail();
    }

    public function findCompanyCarrierSettings(string $companyId, string $carrier): CompanyCarrierSettings
    {
        $this->fail();
    }

    public function storeCompanyCarrierSettings(
        string $companyId,
        string $carrier,
        StoreCompanyCarrierSettingsParams $params,
    ): CompanyCarrierSettings {
        $this->fail();
    }

    public function findCompanySenderOptions(string $companyId, string $carrier): array
    {
        $this->fail();
    }

    public function checkCompanyIntegration(string $companyId, string $carrier): CompanyIntegrationCheck
    {
        $this->fail();
    }

    public function findCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
    ): CompanyAddressCarrierSettings {
        $this->fail();
    }

    public function storeCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
        StoreCompanyAddressCarrierSettingsParams $params,
    ): CompanyAddressCarrierSettings {
        $this->fail();
    }

    public function findCompanyAddressCheckoutOptions(string $companyAddressId): array
    {
        $this->fail();
    }

    public function estimate(EstimateShipmentParams $params): ShipmentEstimate
    {
        $this->fail();
    }

    public function upsertOrderShipment(string $orderId, UpsertOrderShipmentParams $params): Shipment
    {
        $this->fail();
    }

    public function findOrderShipment(string $orderId, bool $withCarrierResponse = false): ?Shipment
    {
        $this->fail();
    }

    public function cancelOrderShipment(string $orderId): ?Shipment
    {
        $this->fail();
    }

    public function updateOrderShipment(string $orderId, UpdateOrderShipmentParams $params): ShipmentUpdateResult
    {
        $this->fail();
    }

    public function deleteOrderShipment(string $orderId): Shipment
    {
        $this->fail();
    }

    public function refreshOrderShipment(string $orderId): ?Shipment
    {
        $this->fail();
    }

    public function downloadOrderShipmentDocument(string $orderId, string $documentType): ShippingDocumentFile
    {
        $this->fail();
    }

    public function findCarrierCompanyIds(string $accountId, string $carrier): array
    {
        $this->fail();
    }

    public function findCompanyRegisters(string $companyId, string $carrier): array
    {
        $this->fail();
    }

    public function findRegistrableShipments(string $companyId, string $carrier): array
    {
        $this->fail();
    }

    public function createShipmentRegister(string $companyId, string $carrier, array $shipmentIds): ShipmentRegister
    {
        $this->fail();
    }

    public function findShipmentRegister(string $registerId): ?ShipmentRegister
    {
        $this->fail();
    }

    public function addShipmentsToRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        $this->fail();
    }

    public function removeShipmentsFromRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        $this->fail();
    }

    public function deleteShipmentRegister(string $registerId): void
    {
        $this->fail();
    }

    public function downloadShipmentRegister(string $registerId): ShippingDocumentFile
    {
        $this->fail();
    }

    private function fail(): never
    {
        throw new ShippingApiException(
            ShippingApiErrorCode::CARRIER_ERROR,
            'Shipping API request failed',
            self::BAD_GATEWAY_HTTP_STATUS,
        );
    }
}

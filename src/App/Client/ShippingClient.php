<?php

/**
 * Description of ShippingClient.php.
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
use Dotsplatform\ShippingApiSdk\DTO\Response\AvailableCarrier;
use Dotsplatform\ShippingApiSdk\DTO\Response\CheckoutCarrierOption;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyAddressCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\PickupPoint;
use Dotsplatform\ShippingApiSdk\DTO\Response\SenderCounterparty;
use Dotsplatform\ShippingApiSdk\DTO\Response\Settlement;
use Dotsplatform\ShippingApiSdk\DTO\Response\Shipment;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentEstimate;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentRegister;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentUpdateResult;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShippingDocumentFile;
use Dotsplatform\ShippingApiSdk\DTO\Response\Street;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyIntegrationCheck;

interface ShippingClient
{
    /**
     * @return AvailableCarrier[]
     */
    public function getAvailableCarriers(): array;

    /**
     * @return Settlement[]
     */
    public function searchSettlements(string $carrier, SearchSettlementsParams $params): array;

    /**
     * @return PickupPoint[]
     */
    public function searchPickupPoints(string $carrier, SearchPickupPointsParams $params): array;

    /**
     * @return Street[]
     */
    public function searchStreets(string $carrier, SearchStreetsParams $params): array;

    public function findCompanyCarrierSettings(string $companyId, string $carrier): CompanyCarrierSettings;

    public function storeCompanyCarrierSettings(
        string $companyId,
        string $carrier,
        StoreCompanyCarrierSettingsParams $params,
    ): CompanyCarrierSettings;

    /**
     * @return SenderCounterparty[]
     */
    public function findCompanySenderOptions(string $companyId, string $carrier): array;

    public function checkCompanyIntegration(string $companyId, string $carrier): CompanyIntegrationCheck;

    public function findCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
    ): CompanyAddressCarrierSettings;

    public function storeCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
        StoreCompanyAddressCarrierSettingsParams $params,
    ): CompanyAddressCarrierSettings;

    /**
     * @return CheckoutCarrierOption[]
     */
    public function findCompanyAddressCheckoutOptions(string $companyAddressId): array;

    public function estimate(EstimateShipmentParams $params): ShipmentEstimate;

    /**
     * A carrier rejection is not an exception: the shipment comes back with
     * status `submission_failed` and `lastError`.
     */
    public function upsertOrderShipment(string $orderId, UpsertOrderShipmentParams $params): Shipment;

    public function findOrderShipment(string $orderId, bool $withCarrierResponse = false): ?Shipment;

    /**
     * Deletes the waybill at the carrier while the parcel is not handed over; null when the order has no shipment.
     */
    public function cancelOrderShipment(string $orderId): ?Shipment;

    /**
     * Allowed only while the shipment is `created`: the carrier keeps the number when it accepts the update; when it
     * refuses, the shipment becomes `recreating` and `isRecreationQueued` is true.
     */
    public function updateOrderShipment(string $orderId, UpdateOrderShipmentParams $params): ShipmentUpdateResult;

    /**
     * Deletes the waybill at the carrier without cancelling the order; the shipment becomes `deleted`.
     */
    public function deleteOrderShipment(string $orderId): Shipment;

    /**
     * Tracks the shipment at the carrier now; null when the order has no shipment.
     */
    public function refreshOrderShipment(string $orderId): ?Shipment;

    public function downloadOrderShipmentDocument(string $orderId, string $documentType): ShippingDocumentFile;

    /**
     * @return string[]
     */
    public function findCarrierCompanyIds(string $accountId, string $carrier): array;

    /**
     * @return ShipmentRegister[]
     */
    public function findCompanyRegisters(string $companyId, string $carrier): array;

    /**
     * @return Shipment[]
     */
    public function findRegistrableShipments(string $companyId, string $carrier): array;

    /**
     * @param  string[]  $shipmentIds
     */
    public function createShipmentRegister(string $companyId, string $carrier, array $shipmentIds): ShipmentRegister;

    public function findShipmentRegister(string $registerId): ?ShipmentRegister;

    /**
     * @param  string[]  $shipmentIds
     */
    public function addShipmentsToRegister(string $registerId, array $shipmentIds): ShipmentRegister;

    /**
     * @param  string[]  $shipmentIds
     */
    public function removeShipmentsFromRegister(string $registerId, array $shipmentIds): ShipmentRegister;

    public function deleteShipmentRegister(string $registerId): void;

    public function downloadShipmentRegister(string $registerId): ShippingDocumentFile;
}

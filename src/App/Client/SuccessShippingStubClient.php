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
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Response\AvailableCarrier;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyAddressCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyCarrierSettings;
use Dotsplatform\ShippingApiSdk\DTO\Response\Shipment;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentEstimate;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentRegister;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShipmentUpdateResult;
use Dotsplatform\ShippingApiSdk\DTO\Response\ShippingDocumentFile;
use Dotsplatform\ShippingApiSdk\Entities\ShippingCarrier;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;
use Dotsplatform\ShippingApiSdk\Entities\ShippingShipmentOperation;
use Dotsplatform\ShippingApiSdk\Entities\ShippingShipmentStatus;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyIntegrationCheck;
use Dotsplatform\ShippingApiSdk\Entities\ShippingIntegrationCheckItemCode;
use Dotsplatform\ShippingApiSdk\Entities\ShippingIntegrationCheckItemStatus;

class SuccessShippingStubClient implements ShippingClient
{
    public const string STUB_SHIPMENT_ID = '019a0000-0000-7000-8000-000000000001';

    public const string STUB_TRACKING_NUMBER = '20450000000000';

    public const float STUB_DELIVERY_COST = 85.0;

    public const string STUB_CURRENCY = 'UAH';

    public const string STUB_REGISTER_ID = '019a0000-0000-7000-8000-000000000002';

    public const string STUB_REGISTER_NUMBER = '105-00000001';

    public const string STUB_DOCUMENT_CONTENTS = '%PDF-1.4 stub';

    public const string STUB_DOCUMENT_CONTENT_TYPE = 'application/pdf';

    private const string SHIPMENT_DOCUMENT_FILE_NAME_FORMAT = 'ttn-%s-%s.pdf';

    private const string REGISTER_DOCUMENT_FILE_NAME_FORMAT = 'register-%s.pdf';

    private const string REGISTER_DATE_FORMAT = 'Y-m-d';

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

    public function checkCompanyIntegration(string $companyId, string $carrier): CompanyIntegrationCheck
    {
        $items = [];
        $codes = [
            ShippingIntegrationCheckItemCode::API_KEY,
            ShippingIntegrationCheckItemCode::SENDER_COUNTERPARTY,
            ShippingIntegrationCheckItemCode::SENDER_TYPE,
            ShippingIntegrationCheckItemCode::CONTACT_PERSON,
            ShippingIntegrationCheckItemCode::PAYMENT_CONTROL,
        ];
        foreach ($codes as $code) {
            $items[] = ['code' => $code, 'status' => ShippingIntegrationCheckItemStatus::OK];
        }

        return CompanyIntegrationCheck::fromArray(['items' => $items]);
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

    public function updateOrderShipment(string $orderId, UpdateOrderShipmentParams $params): ShipmentUpdateResult
    {
        return ShipmentUpdateResult::fromArray([
            'shipment' => $this->buildCreatedShipment($orderId),
            'isRecreationQueued' => false,
        ]);
    }

    public function deleteOrderShipment(string $orderId): Shipment
    {
        return Shipment::fromArray([
            'id' => self::STUB_SHIPMENT_ID,
            'orderId' => $orderId,
            'status' => ShippingShipmentStatus::DELETED,
            'trackingNumber' => self::STUB_TRACKING_NUMBER,
            'allowedOperations' => [ShippingShipmentOperation::CREATE],
        ]);
    }

    public function refreshOrderShipment(string $orderId): ?Shipment
    {
        return $this->buildCreatedShipment($orderId);
    }

    public function downloadOrderShipmentDocument(string $orderId, string $documentType): ShippingDocumentFile
    {
        return $this->buildDocumentFile(
            sprintf(self::SHIPMENT_DOCUMENT_FILE_NAME_FORMAT, self::STUB_TRACKING_NUMBER, $documentType),
        );
    }

    public function findCarrierCompanyIds(string $accountId, string $carrier): array
    {
        return [];
    }

    public function findCompanyRegisters(string $companyId, string $carrier): array
    {
        return [];
    }

    public function findRegistrableShipments(string $companyId, string $carrier): array
    {
        return [];
    }

    public function createShipmentRegister(string $companyId, string $carrier, array $shipmentIds): ShipmentRegister
    {
        return $this->buildRegister(self::STUB_REGISTER_ID, $companyId, $carrier, $shipmentIds);
    }

    public function findShipmentRegister(string $registerId): ?ShipmentRegister
    {
        return null;
    }

    public function addShipmentsToRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        return $this->buildRegister($registerId, '', ShippingCarrier::NOVA_POSHTA, $shipmentIds);
    }

    public function removeShipmentsFromRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        return $this->buildRegister($registerId, '', ShippingCarrier::NOVA_POSHTA, []);
    }

    public function deleteShipmentRegister(string $registerId): void
    {
    }

    public function downloadShipmentRegister(string $registerId): ShippingDocumentFile
    {
        return $this->buildDocumentFile(sprintf(self::REGISTER_DOCUMENT_FILE_NAME_FORMAT, self::STUB_REGISTER_NUMBER));
    }

    private function buildCreatedShipment(string $orderId): Shipment
    {
        return Shipment::fromArray([
            'id' => self::STUB_SHIPMENT_ID,
            'orderId' => $orderId,
            'carrier' => ShippingCarrier::NOVA_POSHTA,
            'status' => ShippingShipmentStatus::CREATED,
            'trackingNumber' => self::STUB_TRACKING_NUMBER,
            'deliveryCost' => self::STUB_DELIVERY_COST,
            'allowedOperations' => [
                ShippingShipmentOperation::UPDATE,
                ShippingShipmentOperation::DELETE,
                ShippingShipmentOperation::REFRESH,
                ShippingShipmentOperation::PRINT,
            ],
        ]);
    }

    /**
     * @param  string[]  $shipmentIds
     */
    private function buildRegister(
        string $registerId,
        string $companyId,
        string $carrier,
        array $shipmentIds,
    ): ShipmentRegister {
        $shipments = [];
        foreach ($shipmentIds as $shipmentId) {
            $shipments[] = [
                'id' => $shipmentId,
                'status' => ShippingShipmentStatus::CREATED,
            ];
        }

        return ShipmentRegister::fromArray([
            'id' => $registerId,
            'companyId' => $companyId,
            'carrier' => $carrier,
            'number' => self::STUB_REGISTER_NUMBER,
            'registerDate' => date(self::REGISTER_DATE_FORMAT),
            'shipments' => $shipments,
        ]);
    }

    private function buildDocumentFile(string $fileName): ShippingDocumentFile
    {
        return ShippingDocumentFile::fromArray([
            'contents' => self::STUB_DOCUMENT_CONTENTS,
            'contentType' => self::STUB_DOCUMENT_CONTENT_TYPE,
            'fileName' => $fileName,
        ]);
    }
}

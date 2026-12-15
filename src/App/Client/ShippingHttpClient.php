<?php

/**
 * Description of ShippingHttpClient.php.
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
use Dotsplatform\ShippingApiSdk\Entities\ShippingApiErrorCode;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use Dotsplatform\ShippingApiSdk\DTO\Response\CompanyIntegrationCheck;

class ShippingHttpClient extends HttpClient implements ShippingClient
{
    private const string CARRIERS_URL = '/api/v1/carriers';

    private const string SETTLEMENTS_URL = '/api/v1/carriers/%s/settlements';

    private const string PICKUP_POINTS_URL = '/api/v1/carriers/%s/pickup-points';

    private const string STREETS_URL = '/api/v1/carriers/%s/streets';

    private const string COMPANY_CARRIER_SETTINGS_URL = '/api/v1/companies/%s/carriers/%s/settings';

    private const string COMPANY_SENDER_OPTIONS_URL = '/api/v1/companies/%s/carriers/%s/sender-options';

    private const string COMPANY_INTEGRATION_CHECK_URL = '/api/v1/companies/%s/carriers/%s/integration-check';

    private const string COMPANY_ADDRESS_CARRIER_SETTINGS_URL = '/api/v1/company-addresses/%s/carriers/%s/settings';

    private const string COMPANY_ADDRESS_CHECKOUT_OPTIONS_URL = '/api/v1/company-addresses/%s/checkout-options';

    private const string ESTIMATES_URL = '/api/v1/estimates';

    private const string ORDER_SHIPMENT_URL = '/api/v1/orders/%s/shipment';

    private const string ORDER_SHIPMENT_CANCEL_URL = '/api/v1/orders/%s/shipment/cancel';

    private const string ORDER_SHIPMENT_DELETE_URL = '/api/v1/orders/%s/shipment/delete';

    private const string ORDER_SHIPMENT_REFRESH_URL = '/api/v1/orders/%s/shipment/refresh';

    private const string ORDER_SHIPMENT_DOCUMENT_URL = '/api/v1/orders/%s/shipment/documents/%s';

    private const string ACCOUNT_CARRIER_COMPANIES_URL = '/api/v1/accounts/%s/carriers/%s/companies';

    private const string COMPANY_REGISTERS_URL = '/api/v1/companies/%s/carriers/%s/registers';

    private const string COMPANY_REGISTRABLE_SHIPMENTS_URL = '/api/v1/companies/%s/carriers/%s/registrable-shipments';

    private const string REGISTER_URL = '/api/v1/registers/%s';

    private const string REGISTER_SHIPMENTS_URL = '/api/v1/registers/%s/shipments';

    private const string REGISTER_SHIPMENTS_REMOVE_URL = '/api/v1/registers/%s/shipments/remove';

    private const string REGISTER_PRINT_URL = '/api/v1/registers/%s/print';

    private const string WITH_CARRIER_RESPONSE_PARAMETER = 'withCarrierResponse';

    private const int NOT_FOUND_HTTP_STATUS = 404;

    public function getAvailableCarriers(): array
    {
        $response = $this->get(self::CARRIERS_URL);

        $carriers = [];
        foreach ($this->extractRows($response, 'carriers') as $row) {
            $carriers[] = AvailableCarrier::fromArray($row);
        }

        return $carriers;
    }

    public function searchSettlements(string $carrier, SearchSettlementsParams $params): array
    {
        $response = $this->get(sprintf(self::SETTLEMENTS_URL, $carrier), [
            'query' => $params->toArray(),
        ]);

        $settlements = [];
        foreach ($this->extractRows($response, 'items') as $row) {
            $settlements[] = Settlement::fromArray($row);
        }

        return $settlements;
    }

    public function searchPickupPoints(string $carrier, SearchPickupPointsParams $params): array
    {
        $response = $this->get(sprintf(self::PICKUP_POINTS_URL, $carrier), [
            'query' => $params->toArray(),
        ]);

        $pickupPoints = [];
        foreach ($this->extractRows($response, 'items') as $row) {
            $pickupPoints[] = PickupPoint::fromArray($row);
        }

        return $pickupPoints;
    }

    public function searchStreets(string $carrier, SearchStreetsParams $params): array
    {
        $response = $this->get(sprintf(self::STREETS_URL, $carrier), [
            'query' => $params->toArray(),
        ]);

        $streets = [];
        foreach ($this->extractRows($response, 'items') as $row) {
            $streets[] = Street::fromArray($row);
        }

        return $streets;
    }

    public function findCompanyCarrierSettings(string $companyId, string $carrier): CompanyCarrierSettings
    {
        return CompanyCarrierSettings::fromArray(
            $this->get(sprintf(self::COMPANY_CARRIER_SETTINGS_URL, $companyId, $carrier)),
        );
    }

    public function storeCompanyCarrierSettings(
        string $companyId,
        string $carrier,
        StoreCompanyCarrierSettingsParams $params,
    ): CompanyCarrierSettings {
        return CompanyCarrierSettings::fromArray(
            $this->put(sprintf(self::COMPANY_CARRIER_SETTINGS_URL, $companyId, $carrier), [
                'json' => $params->toArray(),
            ]),
        );
    }

    public function findCompanySenderOptions(string $companyId, string $carrier): array
    {
        $response = $this->get(sprintf(self::COMPANY_SENDER_OPTIONS_URL, $companyId, $carrier));

        $counterparties = [];
        foreach ($this->extractRows($response, 'counterparties') as $row) {
            $counterparties[] = SenderCounterparty::fromArray($row);
        }

        return $counterparties;
    }

    public function checkCompanyIntegration(string $companyId, string $carrier): CompanyIntegrationCheck
    {
        return CompanyIntegrationCheck::fromArray(
            $this->post(sprintf(self::COMPANY_INTEGRATION_CHECK_URL, $companyId, $carrier)),
        );
    }

    public function findCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
    ): CompanyAddressCarrierSettings {
        return CompanyAddressCarrierSettings::fromArray(
            $this->get(sprintf(self::COMPANY_ADDRESS_CARRIER_SETTINGS_URL, $companyAddressId, $carrier)),
        );
    }

    public function storeCompanyAddressCarrierSettings(
        string $companyAddressId,
        string $carrier,
        StoreCompanyAddressCarrierSettingsParams $params,
    ): CompanyAddressCarrierSettings {
        return CompanyAddressCarrierSettings::fromArray(
            $this->put(sprintf(self::COMPANY_ADDRESS_CARRIER_SETTINGS_URL, $companyAddressId, $carrier), [
                'json' => $params->toArray(),
            ]),
        );
    }

    public function findCompanyAddressCheckoutOptions(string $companyAddressId): array
    {
        $response = $this->get(sprintf(self::COMPANY_ADDRESS_CHECKOUT_OPTIONS_URL, $companyAddressId));

        $options = [];
        foreach ($this->extractRows($response, 'carriers') as $row) {
            $options[] = CheckoutCarrierOption::fromArray($row);
        }

        return $options;
    }

    public function estimate(EstimateShipmentParams $params): ShipmentEstimate
    {
        return ShipmentEstimate::fromArray(
            $this->post(self::ESTIMATES_URL, [
                'json' => $params->toArray(),
            ]),
        );
    }

    public function upsertOrderShipment(string $orderId, UpsertOrderShipmentParams $params): Shipment
    {
        return Shipment::fromArray(
            $this->put(sprintf(self::ORDER_SHIPMENT_URL, $orderId), [
                'json' => $params->toArray(),
            ]),
        );
    }

    public function findOrderShipment(string $orderId, bool $withCarrierResponse = false): ?Shipment
    {
        $options = [];
        if ($withCarrierResponse) {
            $options['query'] = [
                self::WITH_CARRIER_RESPONSE_PARAMETER => 1,
            ];
        }

        try {
            $response = $this->get(sprintf(self::ORDER_SHIPMENT_URL, $orderId), $options);
        } catch (ShippingApiException $exception) {
            if ($this->isNotFound($exception)) {
                return null;
            }

            throw $exception;
        }

        return Shipment::fromArray($response);
    }

    public function cancelOrderShipment(string $orderId): ?Shipment
    {
        try {
            $response = $this->post(sprintf(self::ORDER_SHIPMENT_CANCEL_URL, $orderId));
        } catch (ShippingApiException $exception) {
            if ($this->isNotFound($exception)) {
                return null;
            }

            throw $exception;
        }

        return Shipment::fromArray($response);
    }

    public function updateOrderShipment(string $orderId, UpdateOrderShipmentParams $params): ShipmentUpdateResult
    {
        return ShipmentUpdateResult::fromArray(
            $this->patch(sprintf(self::ORDER_SHIPMENT_URL, $orderId), [
                'json' => $params->toRequestBody(),
            ]),
        );
    }

    public function deleteOrderShipment(string $orderId): Shipment
    {
        return Shipment::fromArray(
            $this->post(sprintf(self::ORDER_SHIPMENT_DELETE_URL, $orderId)),
        );
    }

    public function refreshOrderShipment(string $orderId): ?Shipment
    {
        try {
            $response = $this->post(sprintf(self::ORDER_SHIPMENT_REFRESH_URL, $orderId));
        } catch (ShippingApiException $exception) {
            if ($this->isNotFound($exception)) {
                return null;
            }

            throw $exception;
        }

        return Shipment::fromArray($response);
    }

    public function downloadOrderShipmentDocument(string $orderId, string $documentType): ShippingDocumentFile
    {
        return $this->download(sprintf(self::ORDER_SHIPMENT_DOCUMENT_URL, $orderId, $documentType));
    }

    public function findCarrierCompanyIds(string $accountId, string $carrier): array
    {
        $response = $this->get(sprintf(self::ACCOUNT_CARRIER_COMPANIES_URL, $accountId, $carrier));

        $companyIds = [];
        foreach ($this->extractList($response, 'companyIds') as $companyId) {
            if (! is_string($companyId)) {
                continue;
            }

            $companyIds[] = $companyId;
        }

        return $companyIds;
    }

    public function findCompanyRegisters(string $companyId, string $carrier): array
    {
        $response = $this->get(sprintf(self::COMPANY_REGISTERS_URL, $companyId, $carrier));

        $registers = [];
        foreach ($this->extractRows($response, 'items') as $row) {
            $registers[] = ShipmentRegister::fromArray($row);
        }

        return $registers;
    }

    public function findRegistrableShipments(string $companyId, string $carrier): array
    {
        $response = $this->get(sprintf(self::COMPANY_REGISTRABLE_SHIPMENTS_URL, $companyId, $carrier));

        $shipments = [];
        foreach ($this->extractRows($response, 'items') as $row) {
            $shipments[] = Shipment::fromArray($row);
        }

        return $shipments;
    }

    public function createShipmentRegister(string $companyId, string $carrier, array $shipmentIds): ShipmentRegister
    {
        return ShipmentRegister::fromArray(
            $this->post(sprintf(self::COMPANY_REGISTERS_URL, $companyId, $carrier), [
                'json' => [
                    'shipmentIds' => $shipmentIds,
                ],
            ]),
        );
    }

    public function findShipmentRegister(string $registerId): ?ShipmentRegister
    {
        try {
            $response = $this->get(sprintf(self::REGISTER_URL, $registerId));
        } catch (ShippingApiException $exception) {
            if ($this->isNotFound($exception)) {
                return null;
            }

            throw $exception;
        }

        return ShipmentRegister::fromArray($response);
    }

    public function addShipmentsToRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        return ShipmentRegister::fromArray(
            $this->post(sprintf(self::REGISTER_SHIPMENTS_URL, $registerId), [
                'json' => [
                    'shipmentIds' => $shipmentIds,
                ],
            ]),
        );
    }

    public function removeShipmentsFromRegister(string $registerId, array $shipmentIds): ShipmentRegister
    {
        return ShipmentRegister::fromArray(
            $this->post(sprintf(self::REGISTER_SHIPMENTS_REMOVE_URL, $registerId), [
                'json' => [
                    'shipmentIds' => $shipmentIds,
                ],
            ]),
        );
    }

    public function deleteShipmentRegister(string $registerId): void
    {
        $this->delete(sprintf(self::REGISTER_URL, $registerId));
    }

    public function downloadShipmentRegister(string $registerId): ShippingDocumentFile
    {
        return $this->download(sprintf(self::REGISTER_PRINT_URL, $registerId));
    }

    private function isNotFound(ShippingApiException $exception): bool
    {
        if ($exception->getHttpStatus() !== self::NOT_FOUND_HTTP_STATUS) {
            return false;
        }

        return $exception->getErrorCode() === ShippingApiErrorCode::NOT_FOUND;
    }

    /**
     * @return array<int, array>
     */
    private function extractRows(array $response, string $key): array
    {
        $rows = $response[$key] ?? [];
        if (! is_array($rows)) {
            return [];
        }

        $validRows = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $validRows[] = $row;
        }

        return $validRows;
    }

    private function extractList(array $response, string $key): array
    {
        $values = $response[$key] ?? [];
        if (! is_array($values)) {
            return [];
        }

        return $values;
    }
}

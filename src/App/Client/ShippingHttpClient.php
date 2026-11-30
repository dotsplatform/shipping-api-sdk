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
use Dotsplatform\ShippingApiSdk\DTO\Response\Street;
use Dotsplatform\ShippingApiSdk\Entities\ShippingApiErrorCode;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;

class ShippingHttpClient extends HttpClient implements ShippingClient
{
    private const string CARRIERS_URL = '/api/v1/carriers';

    private const string SETTLEMENTS_URL = '/api/v1/carriers/%s/settlements';

    private const string PICKUP_POINTS_URL = '/api/v1/carriers/%s/pickup-points';

    private const string STREETS_URL = '/api/v1/carriers/%s/streets';

    private const string COMPANY_CARRIER_SETTINGS_URL = '/api/v1/companies/%s/carriers/%s/settings';

    private const string COMPANY_SENDER_OPTIONS_URL = '/api/v1/companies/%s/carriers/%s/sender-options';

    private const string COMPANY_ADDRESS_CARRIER_SETTINGS_URL = '/api/v1/company-addresses/%s/carriers/%s/settings';

    private const string COMPANY_ADDRESS_CHECKOUT_OPTIONS_URL = '/api/v1/company-addresses/%s/checkout-options';

    private const string ESTIMATES_URL = '/api/v1/estimates';

    private const string ORDER_SHIPMENT_URL = '/api/v1/orders/%s/shipment';

    private const string ORDER_SHIPMENT_CANCEL_URL = '/api/v1/orders/%s/shipment/cancel';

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
            if ($this->isShipmentNotFound($exception)) {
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
            if ($this->isShipmentNotFound($exception)) {
                return null;
            }

            throw $exception;
        }

        return Shipment::fromArray($response);
    }

    private function isShipmentNotFound(ShippingApiException $exception): bool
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
}

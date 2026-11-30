<?php

/**
 * Description of ShippingHttpClientTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\Client;

use Dotsplatform\ShippingApiSdk\DTO\Params\EstimateShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchPickupPointsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchSettlementsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\SearchStreetsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\StoreCompanyAddressCarrierSettingsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\StoreCompanyCarrierSettingsParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingInvalidCredentialsException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Tests\Doubles\MockedShippingHttpClient;
use Tests\TestCase;

class ShippingHttpClientTest extends TestCase
{
    private const string COMPANY_ID = '019a0000-0000-7000-8000-00000000c001';

    private const string COMPANY_ADDRESS_ID = '019a0000-0000-7000-8000-00000000a001';

    private const string ACCOUNT_ID = '019a0000-0000-7000-8000-00000000b001';

    private const string ORDER_ID = '019a0000-0000-7000-8000-00000000d001';

    public function testRequestExpectsInternalGatewayTokenAndJsonAcceptHeaders(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, ['carriers' => []]));

        $client->getAvailableCarriers();

        $request = $client->getLastRequest();
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));
        $this->assertSame('shipping.test', $request->getUri()->getHost());
    }

    public function testGetAvailableCarriersExpectsCarriersFromResponse(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'carriers' => [
                ['code' => 'nova_poshta', 'requiresCredentials' => true],
                ['code' => 'fake', 'requiresCredentials' => false],
            ],
        ]));

        $carriers = $client->getAvailableCarriers();

        $this->assertSame('GET', $client->getLastRequest()->getMethod());
        $this->assertSame('/api/v1/carriers', $client->getLastRequest()->getUri()->getPath());
        $this->assertCount(2, $carriers);
        $this->assertSame('nova_poshta', $carriers[0]->getCode());
        $this->assertTrue($carriers[0]->isRequiresCredentials());
        $this->assertSame('fake', $carriers[1]->getCode());
        $this->assertFalse($carriers[1]->isRequiresCredentials());
    }

    public function testSearchSettlementsExpectsQueryAndMappedItems(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                [
                    'id' => 'e718a680-4b33-11e4-ab6d-005056801329',
                    'name' => 'Київ',
                    'label' => 'м. Київ, Київська обл.',
                    'region' => '',
                    'area' => 'Київська',
                    'addressDeliveryAvailable' => true,
                    'pickupPointsCount' => 5542,
                    'carrierData' => ['cityRef' => '8d5a980d-391c-11dd-90d9-001a92567626'],
                ],
            ],
        ]));

        $settlements = $client->searchSettlements('nova_poshta', SearchSettlementsParams::fromArray([
            'query' => 'київ',
            'limit' => 20,
        ]));

        $this->assertSame('/api/v1/carriers/nova_poshta/settlements', $client->getLastRequest()->getUri()->getPath());
        $this->assertSame(['query' => 'київ', 'limit' => '20'], $client->getLastRequestQuery());
        $this->assertCount(1, $settlements);
        $this->assertSame('e718a680-4b33-11e4-ab6d-005056801329', $settlements[0]->getId());
        $this->assertSame('м. Київ, Київська обл.', $settlements[0]->getLabel());
        $this->assertTrue($settlements[0]->isAddressDeliveryAvailable());
        $this->assertSame(5542, $settlements[0]->getPickupPointsCount());
        $this->assertSame(['cityRef' => '8d5a980d-391c-11dd-90d9-001a92567626'], $settlements[0]->getCarrierData());
    }

    public function testSearchPickupPointsExpectsFiltersInQueryAndMappedItems(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                [
                    'id' => 'warehouse-ref',
                    'number' => '1',
                    'type' => 'branch',
                    'name' => 'Відділення №1: вул. Пирогівський шлях, 135',
                    'address' => 'вул. Пирогівський шлях, 135',
                    'latitude' => 50.35,
                    'longitude' => 30.53,
                    'isSelectable' => true,
                    'maxWeightGrams' => 30000,
                ],
            ],
        ]));

        $pickupPoints = $client->searchPickupPoints('nova_poshta', SearchPickupPointsParams::fromArray([
            'settlementId' => 'settlement-ref',
            'carrierData' => ['cityRef' => 'city-ref'],
            'types' => ['branch', 'postomat'],
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'declaredValue' => 1250.0,
            'limit' => 50,
        ]));

        $this->assertSame('/api/v1/carriers/nova_poshta/pickup-points', $client->getLastRequest()->getUri()->getPath());
        $this->assertSame([
            'settlementId' => 'settlement-ref',
            'carrierData' => ['cityRef' => 'city-ref'],
            'types' => ['branch', 'postomat'],
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'declaredValue' => '1250',
            'limit' => '50',
        ], $client->getLastRequestQuery());
        $this->assertCount(1, $pickupPoints);
        $this->assertSame('warehouse-ref', $pickupPoints[0]->getId());
        $this->assertSame('branch', $pickupPoints[0]->getType());
        $this->assertSame(50.35, $pickupPoints[0]->getLatitude());
        $this->assertSame(30000, $pickupPoints[0]->getMaxWeightGrams());
        $this->assertNull($pickupPoints[0]->getMaxDeclaredValue());
    }

    public function testSearchStreetsExpectsQueryAndMappedItems(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                ['id' => 'street-ref', 'name' => 'вул. Хрещатик', 'type' => 'вул.'],
            ],
        ]));

        $streets = $client->searchStreets('nova_poshta', SearchStreetsParams::fromArray([
            'settlementId' => 'settlement-ref',
            'query' => 'хрещ',
        ]));

        $this->assertSame('/api/v1/carriers/nova_poshta/streets', $client->getLastRequest()->getUri()->getPath());
        $this->assertSame(['settlementId' => 'settlement-ref', 'query' => 'хрещ'], $client->getLastRequestQuery());
        $this->assertSame('street-ref', $streets[0]->getId());
        $this->assertSame('вул. Хрещатик', $streets[0]->getName());
        $this->assertSame('вул.', $streets[0]->getType());
    }

    public function testFindCompanyCarrierSettingsExpectsMappedSettings(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'carrier' => 'nova_poshta',
            'enabled' => true,
            'testMode' => true,
            'hasCredentials' => true,
            'apiKeyEnding' => 'a1b2',
            'senderOptions' => ['counterpartyRef' => 'counterparty-ref'],
            'payerType' => 'sender',
            'paymentControlEnabled' => true,
            'parcel' => [
                'weightGrams' => 1000,
                'lengthMm' => 300,
                'widthMm' => 200,
                'heightMm' => 100,
                'cargoDescription' => 'Товари',
            ],
        ]));

        $settings = $client->findCompanyCarrierSettings(self::COMPANY_ID, 'nova_poshta');

        $this->assertSame('GET', $client->getLastRequest()->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/settings',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $this->assertTrue($settings->isEnabled());
        $this->assertTrue($settings->isTestMode());
        $this->assertTrue($settings->hasCredentials());
        $this->assertSame('a1b2', $settings->getApiKeyEnding());
        $this->assertSame(['counterpartyRef' => 'counterparty-ref'], $settings->getSenderOptions());
        $this->assertSame('sender', $settings->getPayerType());
        $this->assertTrue($settings->isPaymentControlEnabled());
        $this->assertSame(1000, $settings->getParcel()?->getWeightGrams());
        $this->assertSame('Товари', $settings->getParcel()?->getCargoDescription());
    }

    public function testFindCompanyCarrierSettingsExpectsDefaultsWhenNothingIsStored(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'accountId' => null,
            'companyId' => self::COMPANY_ID,
            'carrier' => 'nova_poshta',
            'enabled' => false,
            'testMode' => false,
            'hasCredentials' => false,
            'apiKeyEnding' => null,
            'senderOptions' => null,
            'payerType' => 'recipient',
            'paymentControlEnabled' => false,
            'parcel' => null,
        ]));

        $settings = $client->findCompanyCarrierSettings(self::COMPANY_ID, 'nova_poshta');

        $this->assertNull($settings->getAccountId());
        $this->assertFalse($settings->isEnabled());
        $this->assertNull($settings->getParcel());
        $this->assertNull($settings->getSenderOptions());
    }

    public function testStoreCompanyCarrierSettingsExpectsPutWithBodyKeepingNullApiKey(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'companyId' => self::COMPANY_ID,
            'carrier' => 'nova_poshta',
            'enabled' => true,
            'sendCutoffHour' => 17,
        ]));

        $settings = $client->storeCompanyCarrierSettings(
            self::COMPANY_ID,
            'nova_poshta',
            StoreCompanyCarrierSettingsParams::fromArray([
                'accountId' => self::ACCOUNT_ID,
                'enabled' => true,
                'testMode' => true,
                'senderOptions' => ['counterpartyRef' => 'counterparty-ref', 'contactRef' => 'contact-ref', 'contactPhone' => '380631234567'],
                'payerType' => 'recipient',
                'paymentControlEnabled' => false,
                'parcel' => [
                    'weightGrams' => 1000,
                    'lengthMm' => 300,
                    'widthMm' => 200,
                    'heightMm' => 100,
                    'cargoDescription' => 'Товари',
                ],
                'sendCutoffHour' => 17,
            ]),
        );

        $this->assertSame('PUT', $client->getLastRequest()->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/settings',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $this->assertSame([
            'accountId' => self::ACCOUNT_ID,
            'enabled' => true,
            'testMode' => true,
            'apiKey' => null,
            'senderOptions' => ['counterpartyRef' => 'counterparty-ref', 'contactRef' => 'contact-ref', 'contactPhone' => '380631234567'],
            'payerType' => 'recipient',
            'paymentControlEnabled' => false,
            'parcel' => [
                'weightGrams' => 1000,
                'lengthMm' => 300,
                'widthMm' => 200,
                'heightMm' => 100,
                'cargoDescription' => 'Товари',
            ],
            'sendCutoffHour' => 17,
        ], $client->getLastRequestBody());
        $this->assertTrue($settings->isEnabled());
        $this->assertSame(17, $settings->getSendCutoffHour());
    }

    public function testStoreCompanyCarrierSettingsThrowsInvalidCredentialsWhenServiceRejectsKey(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'invalid_credentials',
            'message' => 'API key is invalid',
        ]));

        try {
            $client->storeCompanyCarrierSettings(self::COMPANY_ID, 'nova_poshta', StoreCompanyCarrierSettingsParams::fromArray([
                'accountId' => self::ACCOUNT_ID,
                'enabled' => true,
                'apiKey' => 'wrong-key',
                'payerType' => 'recipient',
            ]));
            $this->fail('ShippingInvalidCredentialsException was not thrown');
        } catch (ShippingInvalidCredentialsException $exception) {
            $this->assertSame('invalid_credentials', $exception->getErrorCode());
            $this->assertSame('API key is invalid', $exception->getMessage());
            $this->assertSame(422, $exception->getHttpStatus());
        }

        $this->assertSame('wrong-key', $client->getLastRequestBody()['apiKey']);
    }

    public function testFindCompanySenderOptionsExpectsCounterpartiesWithContacts(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'counterparties' => [
                [
                    'id' => 'counterparty-ref',
                    'name' => 'ФОП Шевченко',
                    'contacts' => [
                        ['id' => 'contact-ref', 'name' => 'Тарас Шевченко', 'phone' => '380631234567'],
                    ],
                ],
            ],
        ]));

        $counterparties = $client->findCompanySenderOptions(self::COMPANY_ID, 'nova_poshta');

        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/sender-options',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $this->assertSame('ФОП Шевченко', $counterparties[0]->getName());
        $this->assertSame('contact-ref', $counterparties[0]->getContacts()[0]->getId());
        $this->assertSame('380631234567', $counterparties[0]->getContacts()[0]->getPhone());
    }

    public function testFindCompanyAddressCarrierSettingsExpectsMappedSettings(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'enabled' => true,
            'deliveryModes' => ['pickup_point', 'postomat'],
            'senderPoint' => [
                'settlementId' => 'settlement-ref',
                'settlementLabel' => 'м. Київ',
                'pickupPointId' => 'warehouse-ref',
                'pickupPointLabel' => 'Відділення №5',
                'carrierData' => ['cityRef' => 'city-ref'],
            ],
        ]));

        $settings = $client->findCompanyAddressCarrierSettings(self::COMPANY_ADDRESS_ID, 'nova_poshta');

        $this->assertSame(
            '/api/v1/company-addresses/'.self::COMPANY_ADDRESS_ID.'/carriers/nova_poshta/settings',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $this->assertTrue($settings->isEnabled());
        $this->assertSame(['pickup_point', 'postomat'], $settings->getDeliveryModes());
        $this->assertSame('warehouse-ref', $settings->getSenderPoint()?->getPickupPointId());
        $this->assertSame(['cityRef' => 'city-ref'], $settings->getSenderPoint()?->getCarrierData());
    }

    public function testStoreCompanyAddressCarrierSettingsExpectsPutWithBody(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'enabled' => true,
            'deliveryModes' => ['address'],
            'senderPoint' => null,
        ]));

        $settings = $client->storeCompanyAddressCarrierSettings(
            self::COMPANY_ADDRESS_ID,
            'nova_poshta',
            StoreCompanyAddressCarrierSettingsParams::fromArray([
                'accountId' => self::ACCOUNT_ID,
                'companyId' => self::COMPANY_ID,
                'enabled' => true,
                'deliveryModes' => ['address'],
            ]),
        );

        $this->assertSame('PUT', $client->getLastRequest()->getMethod());
        $this->assertSame([
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'enabled' => true,
            'deliveryModes' => ['address'],
            'senderPoint' => null,
        ], $client->getLastRequestBody());
        $this->assertNull($settings->getSenderPoint());
    }

    public function testFindCompanyAddressCheckoutOptionsExpectsCarrierOptions(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'carriers' => [
                [
                    'carrier' => 'nova_poshta',
                    'deliveryModes' => ['pickup_point', 'postomat', 'address'],
                    'payerType' => 'recipient',
                    'paymentControlEnabled' => false,
                ],
            ],
        ]));

        $options = $client->findCompanyAddressCheckoutOptions(self::COMPANY_ADDRESS_ID);

        $this->assertSame(
            '/api/v1/company-addresses/'.self::COMPANY_ADDRESS_ID.'/checkout-options',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $this->assertSame('nova_poshta', $options[0]->getCarrier());
        $this->assertSame(['pickup_point', 'postomat', 'address'], $options[0]->getDeliveryModes());
        $this->assertSame('recipient', $options[0]->getPayerType());
        $this->assertFalse($options[0]->isPaymentControlEnabled());
    }

    public function testEstimateExpectsPostWithBodyAndMappedEstimate(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'cost' => 85.0,
            'currency' => 'UAH',
            'estimatedDeliveryDate' => '2026-11-29',
            'payerType' => 'recipient',
        ]));

        $estimate = $client->estimate(EstimateShipmentParams::fromArray([
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => [
                'id' => 'settlement-ref',
                'carrierData' => ['cityRef' => 'city-ref'],
            ],
            'declaredValue' => 1250.0,
        ]));

        $this->assertSame('POST', $client->getLastRequest()->getMethod());
        $this->assertSame('/api/v1/estimates', $client->getLastRequest()->getUri()->getPath());
        $this->assertSame([
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => [
                'id' => 'settlement-ref',
                'name' => null,
                'label' => null,
                'carrierData' => ['cityRef' => 'city-ref'],
            ],
            // Guzzle encodes JSON without JSON_PRESERVE_ZERO_FRACTION, so a whole float arrives as an integer.
            'declaredValue' => 1250,
            'paymentControlAmount' => null,
        ], $client->getLastRequestBody());
        $this->assertSame(85.0, $estimate->getCost());
        $this->assertSame('UAH', $estimate->getCurrency());
        $this->assertSame('2026-11-29', $estimate->getEstimatedDeliveryDate());
        $this->assertSame('recipient', $estimate->getPayerType());
    }

    public function testEstimateThrowsApiExceptionWhenSettingsAreIncomplete(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'settings_incomplete',
            'message' => 'Carrier settings are incomplete',
        ]));

        $this->expectException(ShippingApiException::class);
        $this->expectExceptionMessage('Carrier settings are incomplete');

        $client->estimate(EstimateShipmentParams::fromArray([
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => ['id' => 'settlement-ref'],
            'declaredValue' => 1250.0,
        ]));
    }

    public function testUpsertOrderShipmentExpectsPutWithBodyAndMappedShipment(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'address',
            'status' => 'submission_failed',
            'carrierStatusCode' => null,
            'carrierStatusText' => null,
            'trackingNumber' => null,
            'deliveryCost' => null,
            'estimatedDeliveryDate' => null,
            'destinationLabel' => 'м. Київ, вул. Хрещатик, 1, кв. 12',
            'lastError' => ['code' => '20000900746', 'message' => 'Recipient phone is invalid'],
            'isTestMode' => false,
            'createdAt' => '2026-11-27T12:00:00+00:00',
            'submittedAt' => null,
            'lastTrackedAt' => null,
            'deletedAt' => null,
        ]));

        $shipment = $client->upsertOrderShipment(self::ORDER_ID, UpsertOrderShipmentParams::fromArray([
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'orderNumber' => '12345',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'address',
            'destination' => [
                'settlement' => [
                    'id' => 'settlement-ref',
                    'name' => 'Київ',
                    'label' => 'м. Київ, Київська обл.',
                    'carrierData' => ['cityRef' => 'city-ref'],
                ],
                'address' => [
                    'streetId' => 'street-ref',
                    'streetName' => 'вул. Хрещатик',
                    'house' => '1',
                    'flat' => '12',
                ],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'phone' => '380631234567',
            ],
            'declaredValue' => 1250.0,
        ]));

        $this->assertSame('PUT', $client->getLastRequest()->getMethod());
        $this->assertSame('/api/v1/orders/'.self::ORDER_ID.'/shipment', $client->getLastRequest()->getUri()->getPath());
        $this->assertSame([
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'orderNumber' => '12345',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'address',
            'destination' => [
                'settlement' => [
                    'id' => 'settlement-ref',
                    'name' => 'Київ',
                    'label' => 'м. Київ, Київська обл.',
                    'carrierData' => ['cityRef' => 'city-ref'],
                ],
                'pickupPoint' => null,
                'address' => [
                    'streetId' => 'street-ref',
                    'streetName' => 'вул. Хрещатик',
                    'house' => '1',
                    'flat' => '12',
                ],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'middleName' => null,
                'phone' => '380631234567',
            ],
            // Guzzle encodes JSON without JSON_PRESERVE_ZERO_FRACTION, so a whole float arrives as an integer.
            'declaredValue' => 1250,
            'paymentControlAmount' => null,
        ], $client->getLastRequestBody());
        $this->assertSame('submission_failed', $shipment->getStatus());
        $this->assertSame('20000900746', $shipment->getLastError()?->getCode());
        $this->assertSame('Recipient phone is invalid', $shipment->getLastError()?->getMessage());
        $this->assertNull($shipment->getTrackingNumber());
        $this->assertNull($shipment->getCarrierResponse());
    }

    public function testFindOrderShipmentExpectsMappedShipment(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'status' => 'test_deleted',
            'trackingNumber' => '20450000000000',
            'deliveryCost' => 85.0,
            'estimatedDeliveryDate' => '2026-11-29',
            'lastError' => null,
            'isTestMode' => true,
            'deletedAt' => '2026-11-27T12:00:03+00:00',
        ]));

        $shipment = $client->findOrderShipment(self::ORDER_ID);

        $this->assertSame('GET', $client->getLastRequest()->getMethod());
        $this->assertSame('', $client->getLastRequest()->getUri()->getQuery());
        $this->assertSame('test_deleted', $shipment?->getStatus());
        $this->assertSame('20450000000000', $shipment?->getTrackingNumber());
        $this->assertSame(85.0, $shipment?->getDeliveryCost());
        $this->assertTrue($shipment?->isTestMode());
        $this->assertSame('2026-11-27T12:00:03+00:00', $shipment?->getDeletedAt());
        $this->assertNull($shipment?->getLastError());
    }

    public function testFindOrderShipmentExpectsCarrierResponseWhenRequested(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'status' => 'created',
            'carrierResponse' => ['success' => true, 'data' => [['IntDocNumber' => '20450000000000']]],
        ]));

        $shipment = $client->findOrderShipment(self::ORDER_ID, true);

        $this->assertSame(['withCarrierResponse' => '1'], $client->getLastRequestQuery());
        $this->assertSame(
            ['success' => true, 'data' => [['IntDocNumber' => '20450000000000']]],
            $shipment?->getCarrierResponse(),
        );
    }

    public function testFindOrderShipmentExpectsNullWhenShipmentIsNotFound(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'not_found',
            'message' => 'Shipment not found',
        ]));

        $this->assertNull($client->findOrderShipment(self::ORDER_ID));
    }

    public function testFindOrderShipmentThrowsWhenNotFoundResponseHasAnotherCode(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'unsupported_carrier',
            'message' => 'Carrier is not supported',
        ]));

        try {
            $client->findOrderShipment(self::ORDER_ID);
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('unsupported_carrier', $exception->getErrorCode());
            $this->assertSame(404, $exception->getHttpStatus());
        }
    }

    public function testCancelOrderShipmentPostsToCancelUrl(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'carrier' => 'nova_poshta',
            'status' => 'cancelled',
            'trackingNumber' => '20450000000000',
            'lastError' => null,
            'deletedAt' => '2026-11-30T12:00:03+00:00',
        ]));

        $shipment = $client->cancelOrderShipment(self::ORDER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/orders/'.self::ORDER_ID.'/shipment/cancel', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('cancelled', $shipment?->getStatus());
        $this->assertSame('2026-11-30T12:00:03+00:00', $shipment?->getDeletedAt());
    }

    public function testCancelOrderShipmentExpectsCancelFailedLastError(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'status' => 'created',
            'lastError' => ['code' => 'cancel_failed', 'message' => 'Document is in transit'],
        ]));

        $shipment = $client->cancelOrderShipment(self::ORDER_ID);

        $this->assertSame('created', $shipment?->getStatus());
        $this->assertSame('cancel_failed', $shipment?->getLastError()?->getCode());
    }

    public function testCancelOrderShipmentExpectsNullWhenShipmentIsNotFound(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'not_found',
            'message' => 'Shipment not found',
        ]));

        $this->assertNull($client->cancelOrderShipment(self::ORDER_ID));
    }

    public function testCancelOrderShipmentThrowsWhenNotFoundResponseHasAnotherCode(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'unsupported_carrier',
            'message' => 'Carrier is not supported',
        ]));

        try {
            $client->cancelOrderShipment(self::ORDER_ID);
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('unsupported_carrier', $exception->getErrorCode());
            $this->assertSame(404, $exception->getHttpStatus());
        }
    }

    public function testRequestThrowsApiExceptionWithValidationErrors(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'validation_failed',
            'message' => 'The query field is required.',
            'errors' => ['query' => ['The query field is required.']],
        ]));

        try {
            $client->searchSettlements('nova_poshta', SearchSettlementsParams::fromArray(['query' => '']));
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertNotInstanceOf(ShippingInvalidCredentialsException::class, $exception);
            $this->assertSame('validation_failed', $exception->getErrorCode());
            $this->assertSame(['query' => ['The query field is required.']], $exception->getValidationErrors());
        }
    }

    public function testRequestThrowsApiExceptionWithHttpStatusMessageWhenBodyIsEmpty(): void
    {
        $client = $this->makeMockedClient(new Response(502));

        try {
            $client->getAvailableCarriers();
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertNull($exception->getErrorCode());
            $this->assertSame('Shipping API request failed: HTTP 502', $exception->getMessage());
            $this->assertSame(502, $exception->getHttpStatus());
        }
    }

    public function testRequestThrowsApiExceptionOnTransportFailure(): void
    {
        $client = new MockedShippingHttpClient(new MockHandler([
            new ConnectException('Connection refused', new Request('GET', '/api/v1/carriers')),
        ]));

        try {
            $client->getAvailableCarriers();
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertNull($exception->getErrorCode());
            $this->assertSame('Connection refused', $exception->getMessage());
            $this->assertSame(0, $exception->getHttpStatus());
        }
    }
}

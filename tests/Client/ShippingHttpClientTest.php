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
use Dotsplatform\ShippingApiSdk\DTO\Params\UpdateOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\DTO\Params\UpsertOrderShipmentParams;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;
use Dotsplatform\ShippingApiSdk\Entities\ShippingApiErrorCode;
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

    private const string SHIPMENT_ID = '019a0000-0000-7000-8000-00000000e001';

    private const string SECOND_SHIPMENT_ID = '019a0000-0000-7000-8000-00000000e002';

    private const string REGISTER_ID = '019a0000-0000-7000-8000-00000000f001';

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

    public function testCheckCompanyIntegrationExpectsPostAndMappedItems(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                ['code' => 'api_key', 'status' => 'ok', 'reason' => null, 'companyAddressId' => null, 'message' => null],
                [
                    'code' => 'payment_control',
                    'status' => 'failed',
                    'reason' => 'payment_control_unavailable',
                    'companyAddressId' => null,
                    'message' => null,
                ],
                ['code' => 'sender_point', 'status' => 'ok', 'reason' => null, 'companyAddressId' => self::COMPANY_ADDRESS_ID, 'message' => null],
            ],
        ]));

        $check = $client->checkCompanyIntegration(self::COMPANY_ID, 'nova_poshta');

        $this->assertSame('POST', $client->getLastRequest()->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/integration-check',
            $client->getLastRequest()->getUri()->getPath(),
        );
        $items = $check->getItems();
        $this->assertCount(3, $items);
        $this->assertSame('payment_control', $items[1]->getCode());
        $this->assertSame('failed', $items[1]->getStatus());
        $this->assertSame('payment_control_unavailable', $items[1]->getReason());
        $this->assertSame(self::COMPANY_ADDRESS_ID, $items[2]->getCompanyAddressId());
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
            'payerType' => null,
        ], $client->getLastRequestBody());
        $this->assertSame('submission_failed', $shipment->getStatus());
        $this->assertSame('20000900746', $shipment->getLastError()?->getCode());
        $this->assertSame('Recipient phone is invalid', $shipment->getLastError()?->getMessage());
        $this->assertNull($shipment->getTrackingNumber());
        $this->assertNull($shipment->getCarrierResponse());
    }

    public function testUpsertOrderShipmentExpectsPayerTypeInBody(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => '019a0000-0000-7000-8000-00000000e001',
            'orderId' => self::ORDER_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'status' => 'created',
            'trackingNumber' => '20450000000000',
            'lastError' => null,
            'isTestMode' => false,
            'createdAt' => '2026-11-27T12:00:00+00:00',
        ]));

        $client->upsertOrderShipment(self::ORDER_ID, UpsertOrderShipmentParams::fromArray([
            'accountId' => self::ACCOUNT_ID,
            'companyId' => self::COMPANY_ID,
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'orderNumber' => '12345',
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'destination' => [
                'settlement' => ['id' => 'settlement-ref', 'name' => 'Київ', 'label' => 'м. Київ'],
                'pickupPoint' => ['id' => 'warehouse-ref', 'number' => '1'],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'phone' => '380631234567',
            ],
            'declaredValue' => 1250.0,
            'payerType' => ShippingPayerType::SENDER,
        ]));

        $this->assertSame('sender', $client->getLastRequestBody()['payerType']);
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

    public function testEstimateExpectsSeatsInBodyWhenTheyAreGiven(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, ['cost' => 120.0, 'currency' => 'UAH']));

        $client->estimate(EstimateShipmentParams::fromArray([
            'companyAddressId' => self::COMPANY_ADDRESS_ID,
            'carrier' => 'nova_poshta',
            'deliveryMode' => 'pickup_point',
            'settlement' => ['id' => 'settlement-ref'],
            'declaredValue' => 1250.0,
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
                ['weightGrams' => 500, 'lengthMm' => 200, 'widthMm' => 150, 'heightMm' => 50],
            ],
        ]));

        $this->assertSame([
            ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ['weightGrams' => 500, 'lengthMm' => 200, 'widthMm' => 150, 'heightMm' => 50],
        ], $client->getLastRequestBody()['seats']);
    }

    public function testFindOrderShipmentExpectsNewFieldsMapped(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => self::SHIPMENT_ID,
            'orderId' => self::ORDER_ID,
            'status' => 'created',
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ],
            'declaredValue' => 1250,
            'paymentControlAmount' => 1250.5,
            'payerType' => 'recipient',
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'middleName' => null,
                'phone' => '380631234567',
            ],
            'destination' => [
                'settlement' => ['id' => 'settlement-ref', 'name' => 'Київ'],
                'pickupPoint' => ['id' => 'warehouse-ref'],
                'address' => null,
            ],
            'trackingDetails' => [
                'seatsAmount' => 1,
                'factualWeightGrams' => 1450,
                'amountToPay' => 85.0,
                'amountPaid' => null,
                'paymentStatus' => 'Очікує оплату',
                'scheduledDeliveryDate' => '2026-12-12',
            ],
            'allowedOperations' => ['update', 'delete', 'refresh', 'print'],
            'editUnavailableReason' => null,
            'shipmentRegisterId' => self::REGISTER_ID,
            'shipmentRegisterNumber' => '105-83106340',
            'printedAt' => '2026-12-11T14:40:00+00:00',
            'recreatedAt' => '2026-12-11T11:53:20+00:00',
        ]));

        $shipment = $client->findOrderShipment(self::ORDER_ID);

        $seats = $shipment?->getSeats() ?? [];
        $this->assertCount(1, $seats);
        $this->assertSame(1500, $seats[0]->getWeightGrams());
        $this->assertSame(100, $seats[0]->getHeightMm());
        $this->assertSame(1250.0, $shipment?->getDeclaredValue());
        $this->assertSame(1250.5, $shipment?->getPaymentControlAmount());
        $this->assertSame('recipient', $shipment?->getPayerType());
        $this->assertSame('Шевченко', $shipment?->getRecipient()?->getLastName());
        $this->assertNull($shipment?->getRecipient()?->getMiddleName());
        $this->assertSame('warehouse-ref', $shipment?->getDestination()['pickupPoint']['id'] ?? null);
        $this->assertSame(1450, $shipment?->getTrackingDetails()?->getFactualWeightGrams());
        $this->assertSame('2026-12-12', $shipment?->getTrackingDetails()?->getScheduledDeliveryDate());
        $this->assertNull($shipment?->getTrackingDetails()?->getAmountPaid());
        $this->assertSame(['update', 'delete', 'refresh', 'print'], $shipment?->getAllowedOperations());
        $this->assertTrue($shipment?->isOperationAllowed('print'));
        $this->assertFalse($shipment?->isOperationAllowed('create'));
        $this->assertSame(self::REGISTER_ID, $shipment?->getShipmentRegisterId());
        $this->assertSame('105-83106340', $shipment?->getShipmentRegisterNumber());
        $this->assertSame('2026-12-11T14:40:00+00:00', $shipment?->getPrintedAt());
        $this->assertSame('2026-12-11T11:53:20+00:00', $shipment?->getRecreatedAt());
        $this->assertTrue($shipment?->isPrinted());
        $this->assertTrue($shipment?->isInRegister());
    }

    public function testFindOrderShipmentExpectsDefaultsWhenServiceOmitsNewFields(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => self::SHIPMENT_ID,
            'orderId' => self::ORDER_ID,
            'status' => 'created',
        ]));

        $shipment = $client->findOrderShipment(self::ORDER_ID);

        $this->assertNull($shipment?->getSeats());
        $this->assertNull($shipment?->getDeclaredValue());
        $this->assertNull($shipment?->getPaymentControlAmount());
        $this->assertNull($shipment?->getPayerType());
        $this->assertNull($shipment?->getRecipient());
        $this->assertNull($shipment?->getDestination());
        $this->assertNull($shipment?->getTrackingDetails());
        $this->assertSame([], $shipment?->getAllowedOperations());
        $this->assertNull($shipment?->getEditUnavailableReason());
        $this->assertNull($shipment?->getShipmentRegisterId());
        $this->assertNull($shipment?->getShipmentRegisterNumber());
        $this->assertNull($shipment?->getPrintedAt());
        $this->assertNull($shipment?->getRecreatedAt());
        $this->assertFalse($shipment?->isPrinted());
        $this->assertFalse($shipment?->isInRegister());
    }

    public function testUpdateOrderShipmentExpectsPatchWithOnlyGivenGroupsAndMappedResult(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'shipment' => [
                'id' => self::SHIPMENT_ID,
                'orderId' => self::ORDER_ID,
                'status' => 'recreating',
                'trackingNumber' => '20450000000000',
                'allowedOperations' => ['refresh', 'print'],
                'editUnavailableReason' => 'recreating',
            ],
            'isRecreationQueued' => true,
        ]));

        $result = $client->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'phone' => '380631234567',
            ],
        ]));

        $request = $client->getLastRequest();
        $this->assertSame('PATCH', $request->getMethod());
        $this->assertSame('/api/v1/orders/'.self::ORDER_ID.'/shipment', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame([
            'seats' => [
                ['weightGrams' => 1500, 'lengthMm' => 300, 'widthMm' => 200, 'heightMm' => 100],
            ],
            'recipient' => [
                'lastName' => 'Шевченко',
                'firstName' => 'Тарас',
                'middleName' => null,
                'phone' => '380631234567',
            ],
        ], $client->getLastRequestBody());
        $this->assertTrue($result->isRecreationQueued());
        $this->assertSame('recreating', $result->getShipment()->getStatus());
        $this->assertSame('recreating', $result->getShipment()->getEditUnavailableReason());
    }

    public function testUpdateOrderShipmentExpectsConfirmRecreateSentOnlyWhenTrue(): void
    {
        $shipmentResponse = [
            'shipment' => ['id' => self::SHIPMENT_ID, 'orderId' => self::ORDER_ID, 'status' => 'recreating'],
            'isRecreationQueued' => true,
        ];
        $confirmedClient = $this->makeMockedClient($this->makeJsonResponse(200, $shipmentResponse));
        $notConfirmedClient = $this->makeMockedClient($this->makeJsonResponse(200, $shipmentResponse));

        $confirmedClient->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
            'declaredValue' => 900.5,
            'confirmRecreate' => true,
        ]));
        $notConfirmedClient->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
            'declaredValue' => 900.5,
            'confirmRecreate' => false,
        ]));

        $this->assertSame(['declaredValue' => 900.5, 'confirmRecreate' => true], $confirmedClient->getLastRequestBody());
        $this->assertSame(['declaredValue' => 900.5], $notConfirmedClient->getLastRequestBody());
    }

    public function testUpdateOrderShipmentThrowsApiExceptionWhenRecreateConfirmationIsRequired(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'recreate_confirmation_required',
            'message' => 'The waybill was printed',
        ]));

        try {
            $client->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
                'declaredValue' => 900.0,
            ]));
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('recreate_confirmation_required', $exception->getErrorCode());
            $this->assertSame(422, $exception->getHttpStatus());
        }
    }

    public function testUpdateOrderShipmentThrowsApiExceptionWithReasonOfInvalidChange(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'invalid_shipment_data',
            'message' => 'A postomat shipment holds exactly one seat',
            'reason' => 'postomat_single_seat',
        ]));

        try {
            $client->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
                'declaredValue' => 900.0,
            ]));
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('invalid_shipment_data', $exception->getErrorCode());
            $this->assertSame('postomat_single_seat', $exception->getReason());
        }
    }

    public function testUpdateOrderShipmentThrowsApiExceptionWhenShipmentIsNotEditable(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'not_editable',
            'message' => 'Shipment is handed over',
        ]));

        try {
            $client->updateOrderShipment(self::ORDER_ID, UpdateOrderShipmentParams::fromArray([
                'declaredValue' => 900.0,
            ]));
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('not_editable', $exception->getErrorCode());
            $this->assertSame(422, $exception->getHttpStatus());
            $this->assertNull($exception->getReason());
        }
    }

    public function testDeleteOrderShipmentPostsToDeleteUrl(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => self::SHIPMENT_ID,
            'orderId' => self::ORDER_ID,
            'status' => 'deleted',
            'allowedOperations' => ['create'],
        ]));

        $shipment = $client->deleteOrderShipment(self::ORDER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/orders/'.self::ORDER_ID.'/shipment/delete', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('deleted', $shipment->getStatus());
        $this->assertSame(['create'], $shipment->getAllowedOperations());
    }

    public function testRefreshOrderShipmentPostsToRefreshUrl(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'id' => self::SHIPMENT_ID,
            'orderId' => self::ORDER_ID,
            'status' => 'in_transit',
        ]));

        $shipment = $client->refreshOrderShipment(self::ORDER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/orders/'.self::ORDER_ID.'/shipment/refresh', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('in_transit', $shipment?->getStatus());
    }

    public function testRefreshOrderShipmentExpectsNullWhenShipmentIsNotFound(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'not_found',
            'message' => 'Shipment not found',
        ]));

        $this->assertNull($client->refreshOrderShipment(self::ORDER_ID));
    }

    public function testDownloadOrderShipmentDocumentExpectsBodyContentTypeAndFileName(): void
    {
        $client = $this->makeMockedClient(new Response(200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ttn-20450000000000-85x85.pdf"',
        ], '%PDF-1.4 document'));

        $document = $client->downloadOrderShipmentDocument(self::ORDER_ID, 'marking_85x85');

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            '/api/v1/orders/'.self::ORDER_ID.'/shipment/documents/marking_85x85',
            $request->getUri()->getPath(),
        );
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('%PDF-1.4 document', $document->getContents());
        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('ttn-20450000000000-85x85.pdf', $document->getFileName());
    }

    public function testDownloadOrderShipmentDocumentExpectsUnquotedFileName(): void
    {
        $client = $this->makeMockedClient(new Response(200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename=ttn-20450000000000.pdf',
        ], '%PDF-1.4 document'));

        $document = $client->downloadOrderShipmentDocument(self::ORDER_ID, 'waybill_a4');

        $this->assertSame('ttn-20450000000000.pdf', $document->getFileName());
    }

    public function testDownloadOrderShipmentDocumentExpectsDefaultsWhenHeadersAreMissing(): void
    {
        $client = $this->makeMockedClient(new Response(200, [], '%PDF-1.4 document'));

        $document = $client->downloadOrderShipmentDocument(self::ORDER_ID, 'waybill_a4');

        $this->assertSame('application/octet-stream', $document->getContentType());
        $this->assertSame('document.pdf', $document->getFileName());
    }

    public function testDownloadOrderShipmentDocumentThrowsApiExceptionWithErrorCode(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(422, [
            'code' => 'not_printable',
            'message' => 'Shipment cannot be printed',
        ]));

        try {
            $client->downloadOrderShipmentDocument(self::ORDER_ID, 'waybill_a4');
            $this->fail('ShippingApiException was not thrown');
        } catch (ShippingApiException $exception) {
            $this->assertSame('not_printable', $exception->getErrorCode());
            $this->assertSame('Shipment cannot be printed', $exception->getMessage());
            $this->assertSame(422, $exception->getHttpStatus());
        }
    }

    public function testFindCarrierCompanyIdsExpectsCompanyIds(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'companyIds' => [self::COMPANY_ID, 12, null],
        ]));

        $companyIds = $client->findCarrierCompanyIds(self::ACCOUNT_ID, 'nova_poshta');

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            '/api/v1/accounts/'.self::ACCOUNT_ID.'/carriers/nova_poshta/companies',
            $request->getUri()->getPath(),
        );
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame([self::COMPANY_ID], $companyIds);
    }

    public function testFindCompanyRegistersExpectsMappedRegisters(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                $this->makeRegisterRow(),
            ],
        ]));

        $registers = $client->findCompanyRegisters(self::COMPANY_ID, 'nova_poshta');

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/registers',
            $request->getUri()->getPath(),
        );
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertCount(1, $registers);
        $this->assertSame(self::REGISTER_ID, $registers[0]->getId());
        $this->assertSame(self::COMPANY_ID, $registers[0]->getCompanyId());
        $this->assertSame('nova_poshta', $registers[0]->getCarrier());
        $this->assertSame('105-00012345', $registers[0]->getNumber());
        $this->assertSame('2026-12-10', $registers[0]->getRegisterDate());
        $this->assertSame('2026-12-10T09:00:00+00:00', $registers[0]->getCreatedAt());
        $shipments = $registers[0]->getShipments();
        $this->assertCount(1, $shipments);
        $this->assertSame(self::SHIPMENT_ID, $shipments[0]->getId());
        $this->assertSame(self::ORDER_ID, $shipments[0]->getOrderId());
        $this->assertSame('12345', $shipments[0]->getOrderNumber());
        $this->assertSame('20450000000000', $shipments[0]->getTrackingNumber());
        $this->assertSame('created', $shipments[0]->getStatus());
    }

    public function testFindRegistrableShipmentsExpectsMappedShipments(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, [
            'items' => [
                ['id' => self::SHIPMENT_ID, 'orderId' => self::ORDER_ID, 'status' => 'created'],
            ],
        ]));

        $shipments = $client->findRegistrableShipments(self::COMPANY_ID, 'nova_poshta');

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/registrable-shipments',
            $request->getUri()->getPath(),
        );
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertCount(1, $shipments);
        $this->assertSame(self::SHIPMENT_ID, $shipments[0]->getId());
    }

    public function testCreateShipmentRegisterPostsShipmentIds(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(201, $this->makeRegisterRow()));

        $register = $client->createShipmentRegister(
            self::COMPANY_ID,
            'nova_poshta',
            [self::SHIPMENT_ID, self::SECOND_SHIPMENT_ID],
        );

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(
            '/api/v1/companies/'.self::COMPANY_ID.'/carriers/nova_poshta/registers',
            $request->getUri()->getPath(),
        );
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame(
            ['shipmentIds' => [self::SHIPMENT_ID, self::SECOND_SHIPMENT_ID]],
            $client->getLastRequestBody(),
        );
        $this->assertSame(self::REGISTER_ID, $register->getId());
    }

    public function testFindShipmentRegisterExpectsMappedRegister(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, $this->makeRegisterRow()));

        $register = $client->findShipmentRegister(self::REGISTER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/api/v1/registers/'.self::REGISTER_ID, $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('105-00012345', $register?->getNumber());
    }

    public function testFindShipmentRegisterExpectsNullWhenRegisterIsNotFound(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(404, [
            'code' => 'not_found',
            'message' => 'Register not found',
        ]));

        $this->assertNull($client->findShipmentRegister(self::REGISTER_ID));
    }

    public function testAddShipmentsToRegisterPostsShipmentIds(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, $this->makeRegisterRow()));

        $register = $client->addShipmentsToRegister(self::REGISTER_ID, [self::SECOND_SHIPMENT_ID]);

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/registers/'.self::REGISTER_ID.'/shipments', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame(['shipmentIds' => [self::SECOND_SHIPMENT_ID]], $client->getLastRequestBody());
        $this->assertSame(self::REGISTER_ID, $register->getId());
    }

    public function testRemoveShipmentsFromRegisterPostsShipmentIds(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(200, $this->makeRegisterRow()));

        $register = $client->removeShipmentsFromRegister(self::REGISTER_ID, [self::SECOND_SHIPMENT_ID]);

        $request = $client->getLastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/api/v1/registers/'.self::REGISTER_ID.'/shipments/remove', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame(['shipmentIds' => [self::SECOND_SHIPMENT_ID]], $client->getLastRequestBody());
        $this->assertSame(self::REGISTER_ID, $register->getId());
    }

    public function testDeleteShipmentRegisterSendsDeleteRequest(): void
    {
        $client = $this->makeMockedClient(new Response(204));

        $client->deleteShipmentRegister(self::REGISTER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('DELETE', $request->getMethod());
        $this->assertSame('/api/v1/registers/'.self::REGISTER_ID, $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
    }

    public function testDeleteShipmentRegisterThrowsApiExceptionOnCarrierError(): void
    {
        $client = $this->makeMockedClient($this->makeJsonResponse(502, [
            'code' => 'carrier_error',
            'message' => 'Register cannot be deleted',
        ]));

        $this->expectException(ShippingApiException::class);
        $this->expectExceptionMessage('Register cannot be deleted');

        $client->deleteShipmentRegister(self::REGISTER_ID);
    }

    public function testDownloadShipmentRegisterExpectsDocument(): void
    {
        $client = $this->makeMockedClient(new Response(200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="register-105-00012345.pdf"',
        ], '%PDF-1.4 register'));

        $document = $client->downloadShipmentRegister(self::REGISTER_ID);

        $request = $client->getLastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/api/v1/registers/'.self::REGISTER_ID.'/print', $request->getUri()->getPath());
        $this->assertSame('test-internal-gateway-token', $request->getHeaderLine('X-Internal-Gateway-Token'));
        $this->assertSame('%PDF-1.4 register', $document->getContents());
        $this->assertSame('application/pdf', $document->getContentType());
        $this->assertSame('register-105-00012345.pdf', $document->getFileName());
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

    private function makeRegisterRow(): array
    {
        return [
            'id' => self::REGISTER_ID,
            'companyId' => self::COMPANY_ID,
            'carrier' => 'nova_poshta',
            'number' => '105-00012345',
            'registerDate' => '2026-12-10',
            'createdAt' => '2026-12-10T09:00:00+00:00',
            'shipments' => [
                [
                    'id' => self::SHIPMENT_ID,
                    'orderId' => self::ORDER_ID,
                    'orderNumber' => '12345',
                    'trackingNumber' => '20450000000000',
                    'status' => 'created',
                ],
            ],
        ];
    }
}

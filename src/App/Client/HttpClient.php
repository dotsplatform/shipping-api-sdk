<?php

/**
 * Description of HttpClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Client;

use Dotsplatform\ShippingApiSdk\Entities\ShippingApiErrorCode;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingApiException;
use Dotsplatform\ShippingApiSdk\Exceptions\ShippingInvalidCredentialsException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use Psr\Http\Message\ResponseInterface;

abstract class HttpClient
{
    private const string INTERNAL_GATEWAY_TOKEN_HEADER = 'X-Internal-Gateway-Token';

    private const int CONNECT_TIMEOUT_SECONDS = 3;

    // Waybill creation waits for the carrier API, so the timeout is longer than for a plain lookup.
    private const int REQUEST_TIMEOUT_SECONDS = 20;

    private const int FIRST_ERROR_HTTP_STATUS = 400;

    private const int UNPROCESSABLE_ENTITY_HTTP_STATUS = 422;

    protected string $serviceHost;

    protected string $gatewayToken;

    protected ?GuzzleClient $client = null;

    public function __construct()
    {
        $host = config('shipping-api-sdk.shipping-server.host');
        $token = config('shipping-api-sdk.shipping-server.token');
        $this->serviceHost = is_string($host) ? $host : '';
        $this->gatewayToken = is_string($token) ? $token : '';
    }

    protected function createHandlerStack(): HandlerStack
    {
        return HandlerStack::create();
    }

    protected function makeClient(): GuzzleClient
    {
        if ($this->client === null) {
            $this->client = new GuzzleClient([
                'base_uri' => $this->serviceHost,
                'handler' => $this->createHandlerStack(),
                'headers' => [
                    'Accept' => 'application/json',
                    self::INTERNAL_GATEWAY_TOKEN_HEADER => $this->gatewayToken,
                ],
                'http_errors' => false,
                'connect_timeout' => self::CONNECT_TIMEOUT_SECONDS,
                'timeout' => self::REQUEST_TIMEOUT_SECONDS,
            ]);
        }

        return $this->client;
    }

    protected function get(string $uri, array $options = []): array
    {
        return $this->request('GET', $uri, $options);
    }

    protected function post(string $uri, array $options = []): array
    {
        return $this->request('POST', $uri, $options);
    }

    protected function put(string $uri, array $options = []): array
    {
        return $this->request('PUT', $uri, $options);
    }

    private function request(string $method, string $uri, array $options): array
    {
        try {
            $response = $this->makeClient()->request($method, $uri, $options);
        } catch (GuzzleException $exception) {
            throw new ShippingApiException(null, $exception->getMessage());
        }

        $this->assertSuccessful($response);

        return $this->decode($response);
    }

    private function assertSuccessful(ResponseInterface $response): void
    {
        $httpStatus = $response->getStatusCode();
        if ($httpStatus < self::FIRST_ERROR_HTTP_STATUS) {
            return;
        }

        $body = $this->decode($response);
        $errorCode = $this->findStringValue($body, 'code');
        $message = $this->findStringValue($body, 'message') ?? 'Shipping API request failed: HTTP '.$httpStatus;
        $validationErrors = $this->findValidationErrors($body);

        $isInvalidCredentials = $httpStatus === self::UNPROCESSABLE_ENTITY_HTTP_STATUS
            && $errorCode === ShippingApiErrorCode::INVALID_CREDENTIALS;
        if ($isInvalidCredentials) {
            throw new ShippingInvalidCredentialsException($errorCode, $message, $httpStatus, $validationErrors);
        }

        throw new ShippingApiException($errorCode, $message, $httpStatus, $validationErrors);
    }

    private function findStringValue(array $body, string $key): ?string
    {
        $value = $body[$key] ?? null;

        return is_string($value) ? $value : null;
    }

    private function findValidationErrors(array $body): array
    {
        $validationErrors = $body['errors'] ?? [];

        return is_array($validationErrors) ? $validationErrors : [];
    }

    private function decode(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        if ($body === '') {
            return [];
        }

        $decoded = json_decode($body, true);

        return is_array($decoded) ? $decoded : [];
    }
}

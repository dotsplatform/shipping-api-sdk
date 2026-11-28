<?php

/**
 * Description of MockedShippingHttpClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\Doubles;

use Dotsplatform\ShippingApiSdk\Client\ShippingHttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;
use RuntimeException;

class MockedShippingHttpClient extends ShippingHttpClient
{
    private array $history = [];

    public function __construct(
        private readonly MockHandler $mockHandler,
    ) {
        parent::__construct();
    }

    protected function createHandlerStack(): HandlerStack
    {
        $handlerStack = HandlerStack::create($this->mockHandler);
        $handlerStack->push(Middleware::history($this->history));

        return $handlerStack;
    }

    public function getLastRequest(): RequestInterface
    {
        $lastTransaction = end($this->history);
        if ($lastTransaction === false) {
            throw new RuntimeException('No request was sent');
        }

        return $lastTransaction['request'];
    }

    public function getLastRequestBody(): array
    {
        return json_decode((string) $this->getLastRequest()->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function getLastRequestQuery(): array
    {
        parse_str($this->getLastRequest()->getUri()->getQuery(), $query);

        return $query;
    }
}

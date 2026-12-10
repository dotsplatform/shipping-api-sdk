<?php

/**
 * Description of ShippingApiException.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\Exceptions;

use RuntimeException;

class ShippingApiException extends RuntimeException
{
    public function __construct(
        private readonly ?string $errorCode,
        string $message = '',
        private readonly int $httpStatus = 0,
        private readonly array $validationErrors = [],
        private readonly ?string $reason = null,
    ) {
        parent::__construct($message);
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    public function getValidationErrors(): array
    {
        return $this->validationErrors;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }
}

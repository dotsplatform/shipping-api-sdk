<?php

/**
 * Description of ShipmentError.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentError extends DTO
{
    protected string $code = '';

    protected ?string $message = null;

    protected ?string $reason = null;

    public function getCode(): string
    {
        return $this->code;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }
}

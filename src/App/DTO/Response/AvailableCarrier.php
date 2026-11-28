<?php

/**
 * Description of AvailableCarrier.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class AvailableCarrier extends DTO
{
    protected string $code = '';

    protected bool $requiresCredentials = false;

    public function getCode(): string
    {
        return $this->code;
    }

    public function isRequiresCredentials(): bool
    {
        return $this->requiresCredentials;
    }
}

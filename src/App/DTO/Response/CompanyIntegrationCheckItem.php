<?php

/**
 * Description of CompanyIntegrationCheckItem.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class CompanyIntegrationCheckItem extends DTO
{
    protected string $code = '';

    protected string $status = '';

    protected ?string $reason = null;

    protected ?string $companyAddressId = null;

    protected ?string $message = null;

    public function getCode(): string
    {
        return $this->code;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function getCompanyAddressId(): ?string
    {
        return $this->companyAddressId;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }
}

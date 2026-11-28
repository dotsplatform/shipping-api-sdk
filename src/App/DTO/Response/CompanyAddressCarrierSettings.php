<?php

/**
 * Description of CompanyAddressCarrierSettings.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSenderPoint;

class CompanyAddressCarrierSettings extends DTO
{
    protected ?string $accountId = null;

    protected ?string $companyId = null;

    protected string $companyAddressId = '';

    protected string $carrier = '';

    protected bool $enabled = false;

    /** @var string[] */
    protected array $deliveryModes = [];

    protected ?ShippingSenderPoint $senderPoint = null;

    public function getAccountId(): ?string
    {
        return $this->accountId;
    }

    public function getCompanyId(): ?string
    {
        return $this->companyId;
    }

    public function getCompanyAddressId(): string
    {
        return $this->companyAddressId;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    /**
     * @return string[]
     */
    public function getDeliveryModes(): array
    {
        return $this->deliveryModes;
    }

    public function getSenderPoint(): ?ShippingSenderPoint
    {
        return $this->senderPoint;
    }
}

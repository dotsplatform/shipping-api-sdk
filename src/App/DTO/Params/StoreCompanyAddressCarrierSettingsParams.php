<?php

/**
 * Description of StoreCompanyAddressCarrierSettingsParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSenderPoint;

class StoreCompanyAddressCarrierSettingsParams extends DTO
{
    protected string $accountId;

    protected string $companyId;

    protected bool $enabled;

    /** @var string[] */
    protected array $deliveryModes = [];

    protected ?ShippingSenderPoint $senderPoint = null;

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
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

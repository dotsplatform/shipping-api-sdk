<?php

/**
 * Description of CheckoutCarrierOption.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;

class CheckoutCarrierOption extends DTO
{
    protected string $carrier = '';

    /** @var string[] */
    protected array $deliveryModes = [];

    protected string $payerType = ShippingPayerType::RECIPIENT;

    protected bool $paymentControlEnabled = false;

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    /**
     * @return string[]
     */
    public function getDeliveryModes(): array
    {
        return $this->deliveryModes;
    }

    public function getPayerType(): string
    {
        return $this->payerType;
    }

    public function isPaymentControlEnabled(): bool
    {
        return $this->paymentControlEnabled;
    }
}

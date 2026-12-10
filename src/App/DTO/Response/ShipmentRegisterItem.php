<?php

/**
 * Description of ShipmentRegisterItem.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentRegisterItem extends DTO
{
    protected string $id = '';

    protected string $orderId = '';

    protected ?string $orderNumber = null;

    protected ?string $trackingNumber = null;

    protected string $status = '';

    public function getId(): string
    {
        return $this->id;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getOrderNumber(): ?string
    {
        return $this->orderNumber;
    }

    public function getTrackingNumber(): ?string
    {
        return $this->trackingNumber;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}

<?php

/**
 * Description of ShipmentRegister.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentRegister extends DTO
{
    protected string $id = '';

    protected string $companyId = '';

    protected string $carrier = '';

    protected ?string $number = null;

    // Y-m-d
    protected string $registerDate = '';

    protected ?string $createdAt = null;

    /** @var array<mixed> raw `{id, orderId, orderNumber, trackingNumber, status}` rows as returned by the service */
    protected array $shipments = [];

    public function getId(): string
    {
        return $this->id;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function getRegisterDate(): string
    {
        return $this->registerDate;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    /**
     * @return ShipmentRegisterItem[]
     */
    public function getShipments(): array
    {
        $shipments = [];
        foreach ($this->shipments as $shipment) {
            if (! is_array($shipment)) {
                continue;
            }

            $shipments[] = ShipmentRegisterItem::fromArray($shipment);
        }

        return $shipments;
    }
}

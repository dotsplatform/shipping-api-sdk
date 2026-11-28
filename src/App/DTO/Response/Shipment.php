<?php

/**
 * Description of Shipment.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class Shipment extends DTO
{
    protected string $id = '';

    protected string $orderId = '';

    protected string $carrier = '';

    protected string $deliveryMode = '';

    protected string $status = '';

    protected ?string $carrierStatusCode = null;

    protected ?string $carrierStatusText = null;

    protected ?string $trackingNumber = null;

    protected ?float $deliveryCost = null;

    protected ?string $estimatedDeliveryDate = null;

    protected ?string $destinationLabel = null;

    protected ?ShipmentError $lastError = null;

    protected bool $isTestMode = false;

    protected ?string $createdAt = null;

    protected ?string $submittedAt = null;

    protected ?string $lastTrackedAt = null;

    protected ?string $deletedAt = null;

    // returned only when requested with withCarrierResponse
    protected ?array $carrierResponse = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function getDeliveryMode(): string
    {
        return $this->deliveryMode;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCarrierStatusCode(): ?string
    {
        return $this->carrierStatusCode;
    }

    public function getCarrierStatusText(): ?string
    {
        return $this->carrierStatusText;
    }

    public function getTrackingNumber(): ?string
    {
        return $this->trackingNumber;
    }

    public function getDeliveryCost(): ?float
    {
        return $this->deliveryCost;
    }

    public function getEstimatedDeliveryDate(): ?string
    {
        return $this->estimatedDeliveryDate;
    }

    public function getDestinationLabel(): ?string
    {
        return $this->destinationLabel;
    }

    public function getLastError(): ?ShipmentError
    {
        return $this->lastError;
    }

    public function isTestMode(): bool
    {
        return $this->isTestMode;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getSubmittedAt(): ?string
    {
        return $this->submittedAt;
    }

    public function getLastTrackedAt(): ?string
    {
        return $this->lastTrackedAt;
    }

    public function getDeletedAt(): ?string
    {
        return $this->deletedAt;
    }

    public function getCarrierResponse(): ?array
    {
        return $this->carrierResponse;
    }
}

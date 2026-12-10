<?php

/**
 * Description of Shipment.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSeat;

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

    // The fields below are absent in responses of a shipping service older than 1.1.0 and keep their defaults then.

    /** @var array<mixed>|null raw `{weightGrams, lengthMm, widthMm, heightMm}` rows as returned by the service */
    protected ?array $seats = null;

    protected ?float $declaredValue = null;

    protected ?float $paymentControlAmount = null;

    protected ?string $payerType = null;

    protected ?ShipmentRecipient $recipient = null;

    // raw stored destination: `{settlement, pickupPoint, address}`
    protected ?array $destination = null;

    protected ?ShipmentTrackingDetails $trackingDetails = null;

    /** @var string[] ShippingShipmentOperation values */
    protected array $allowedOperations = [];

    protected ?string $editUnavailableReason = null;

    protected ?string $shipmentRegisterId = null;

    protected ?string $shipmentRegisterNumber = null;

    // ISO-8601; set when the waybill was printed through the service (or the carrier refused an update as printed)
    protected ?string $printedAt = null;

    // ISO-8601; set when the waybill was re-created under a new number
    protected ?string $recreatedAt = null;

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

    /**
     * @return ShippingSeat[]|null
     */
    public function getSeats(): ?array
    {
        if ($this->seats === null) {
            return null;
        }

        return ShippingSeat::fromList($this->seats);
    }

    public function getDeclaredValue(): ?float
    {
        return $this->declaredValue;
    }

    public function getPaymentControlAmount(): ?float
    {
        return $this->paymentControlAmount;
    }

    public function getPayerType(): ?string
    {
        return $this->payerType;
    }

    public function getRecipient(): ?ShipmentRecipient
    {
        return $this->recipient;
    }

    public function getDestination(): ?array
    {
        return $this->destination;
    }

    public function getTrackingDetails(): ?ShipmentTrackingDetails
    {
        return $this->trackingDetails;
    }

    /**
     * @return string[]
     */
    public function getAllowedOperations(): array
    {
        return $this->allowedOperations;
    }

    public function isOperationAllowed(string $operation): bool
    {
        return in_array($operation, $this->allowedOperations, true);
    }

    public function getEditUnavailableReason(): ?string
    {
        return $this->editUnavailableReason;
    }

    public function getShipmentRegisterId(): ?string
    {
        return $this->shipmentRegisterId;
    }

    public function getShipmentRegisterNumber(): ?string
    {
        return $this->shipmentRegisterNumber;
    }

    public function getPrintedAt(): ?string
    {
        return $this->printedAt;
    }

    public function getRecreatedAt(): ?string
    {
        return $this->recreatedAt;
    }

    public function isPrinted(): bool
    {
        return $this->printedAt !== null;
    }

    public function isInRegister(): bool
    {
        return $this->shipmentRegisterId !== null;
    }
}

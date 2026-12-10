<?php

/**
 * Description of ShipmentTrackingDetails.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentTrackingDetails extends DTO
{
    protected ?int $seatsAmount = null;

    protected ?int $factualWeightGrams = null;

    protected ?float $amountToPay = null;

    protected ?float $amountPaid = null;

    protected ?float $paymentControlAmount = null;

    protected ?string $paymentStatus = null;

    protected ?string $undeliveryReason = null;

    // Y-m-d dates in the carrier's timezone
    protected ?string $scheduledDeliveryDate = null;

    protected ?string $actualDeliveryDate = null;

    protected ?string $storageStartDate = null;

    protected ?string $paidStorageStartDate = null;

    public function getSeatsAmount(): ?int
    {
        return $this->seatsAmount;
    }

    public function getFactualWeightGrams(): ?int
    {
        return $this->factualWeightGrams;
    }

    public function getAmountToPay(): ?float
    {
        return $this->amountToPay;
    }

    public function getAmountPaid(): ?float
    {
        return $this->amountPaid;
    }

    public function getPaymentControlAmount(): ?float
    {
        return $this->paymentControlAmount;
    }

    public function getPaymentStatus(): ?string
    {
        return $this->paymentStatus;
    }

    public function getUndeliveryReason(): ?string
    {
        return $this->undeliveryReason;
    }

    public function getScheduledDeliveryDate(): ?string
    {
        return $this->scheduledDeliveryDate;
    }

    public function getActualDeliveryDate(): ?string
    {
        return $this->actualDeliveryDate;
    }

    public function getStorageStartDate(): ?string
    {
        return $this->storageStartDate;
    }

    public function getPaidStorageStartDate(): ?string
    {
        return $this->paidStorageStartDate;
    }
}

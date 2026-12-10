<?php

/**
 * Description of UpdateOrderShipmentParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingSeat;

class UpdateOrderShipmentParams extends DTO
{
    /** @var array<mixed>|null ShippingSeat objects or `{weightGrams, lengthMm, widthMm, heightMm}` rows */
    protected ?array $seats = null;

    protected ?ShipmentRecipientParams $recipient = null;

    protected ?string $deliveryMode = null;

    protected ?ShipmentDestinationParams $destination = null;

    protected ?float $declaredValue = null;

    protected ?float $paymentControlAmount = null;

    // a null paymentControlAmount is sent (to clear it) only with this flag; a non-null amount is always sent
    protected bool $hasPaymentControlAmount = false;

    // required by the service for a printed waybill: the change re-creates it under a new number
    protected bool $confirmRecreate = false;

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

    public function getRecipient(): ?ShipmentRecipientParams
    {
        return $this->recipient;
    }

    public function getDeliveryMode(): ?string
    {
        return $this->deliveryMode;
    }

    public function getDestination(): ?ShipmentDestinationParams
    {
        return $this->destination;
    }

    public function getDeclaredValue(): ?float
    {
        return $this->declaredValue;
    }

    public function getPaymentControlAmount(): ?float
    {
        return $this->paymentControlAmount;
    }

    public function hasPaymentControlAmount(): bool
    {
        return $this->hasPaymentControlAmount;
    }

    public function isRecreateConfirmed(): bool
    {
        return $this->confirmRecreate;
    }

    public function toRequestBody(): array
    {
        $body = [];

        $seats = $this->getSeats();
        if ($seats !== null) {
            $body['seats'] = ShippingSeat::toRows($seats);
        }

        if ($this->recipient !== null) {
            $body['recipient'] = $this->recipient->toArray();
        }

        if ($this->deliveryMode !== null) {
            $body['deliveryMode'] = $this->deliveryMode;
        }

        if ($this->destination !== null) {
            $body['destination'] = $this->destination->toArray();
        }

        if ($this->declaredValue !== null) {
            $body['declaredValue'] = $this->declaredValue;
        }

        if ($this->isPaymentControlAmountSent()) {
            $body['paymentControlAmount'] = $this->paymentControlAmount;
        }

        if ($this->confirmRecreate) {
            $body['confirmRecreate'] = true;
        }

        return $body;
    }

    private function isPaymentControlAmountSent(): bool
    {
        if ($this->hasPaymentControlAmount) {
            return true;
        }

        return $this->paymentControlAmount !== null;
    }
}

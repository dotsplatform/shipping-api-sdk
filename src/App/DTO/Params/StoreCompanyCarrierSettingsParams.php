<?php

/**
 * Description of StoreCompanyCarrierSettingsParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingParcel;

class StoreCompanyCarrierSettingsParams extends DTO
{
    protected string $accountId;

    protected bool $enabled;

    protected bool $testMode = false;

    // null keeps the key already stored by the service; a new key is validated against the carrier
    protected ?string $apiKey = null;

    protected ?array $senderOptions = null;

    protected string $payerType;

    protected bool $paymentControlEnabled = false;

    protected ?ShippingParcel $parcel = null;

    // From this hour (Kyiv time) a waybill is created with the next day as the send date; null keeps today
    protected ?int $sendCutoffHour = null;

    public function getAccountId(): string
    {
        return $this->accountId;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function getSenderOptions(): ?array
    {
        return $this->senderOptions;
    }

    public function getPayerType(): string
    {
        return $this->payerType;
    }

    public function isPaymentControlEnabled(): bool
    {
        return $this->paymentControlEnabled;
    }

    public function getParcel(): ?ShippingParcel
    {
        return $this->parcel;
    }

    public function getSendCutoffHour(): ?int
    {
        return $this->sendCutoffHour;
    }
}

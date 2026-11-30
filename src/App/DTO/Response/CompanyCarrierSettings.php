<?php

/**
 * Description of CompanyCarrierSettings.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\ShippingApiSdk\DTO\Common\ShippingParcel;
use Dotsplatform\ShippingApiSdk\Entities\ShippingPayerType;

class CompanyCarrierSettings extends DTO
{
    protected ?string $accountId = null;

    protected string $companyId = '';

    protected string $carrier = '';

    protected bool $enabled = false;

    protected bool $testMode = false;

    protected bool $hasCredentials = false;

    protected ?string $apiKeyEnding = null;

    protected ?array $senderOptions = null;

    protected string $payerType = ShippingPayerType::RECIPIENT;

    protected bool $paymentControlEnabled = false;

    protected ?ShippingParcel $parcel = null;

    protected ?int $sendCutoffHour = null;

    public function getAccountId(): ?string
    {
        return $this->accountId;
    }

    public function getCompanyId(): string
    {
        return $this->companyId;
    }

    public function getCarrier(): string
    {
        return $this->carrier;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function isTestMode(): bool
    {
        return $this->testMode;
    }

    public function hasCredentials(): bool
    {
        return $this->hasCredentials;
    }

    public function getApiKeyEnding(): ?string
    {
        return $this->apiKeyEnding;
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

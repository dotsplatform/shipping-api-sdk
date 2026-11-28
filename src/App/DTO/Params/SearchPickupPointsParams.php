<?php

/**
 * Description of SearchPickupPointsParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class SearchPickupPointsParams extends DTO
{
    protected string $settlementId;

    protected array $carrierData = [];

    /** @var string[] */
    protected array $types = [];

    protected ?string $query = null;

    protected ?string $companyAddressId = null;

    protected ?float $declaredValue = null;

    protected ?int $limit = null;

    public function getSettlementId(): string
    {
        return $this->settlementId;
    }

    public function getCarrierData(): array
    {
        return $this->carrierData;
    }

    /**
     * @return string[]
     */
    public function getTypes(): array
    {
        return $this->types;
    }

    public function getQuery(): ?string
    {
        return $this->query;
    }

    public function getCompanyAddressId(): ?string
    {
        return $this->companyAddressId;
    }

    public function getDeclaredValue(): ?float
    {
        return $this->declaredValue;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray(), fn ($value) => $value !== null && $value !== []);
    }
}

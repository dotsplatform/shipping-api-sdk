<?php

/**
 * Description of PickupPoint.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class PickupPoint extends DTO
{
    protected string $id = '';

    protected string $number = '';

    protected string $type = '';

    protected string $name = '';

    protected string $address = '';

    protected ?float $latitude = null;

    protected ?float $longitude = null;

    protected bool $isSelectable = true;

    protected ?int $maxWeightGrams = null;

    protected ?int $maxLengthMm = null;

    protected ?int $maxWidthMm = null;

    protected ?int $maxHeightMm = null;

    protected ?float $maxDeclaredValue = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function isSelectable(): bool
    {
        return $this->isSelectable;
    }

    public function getMaxWeightGrams(): ?int
    {
        return $this->maxWeightGrams;
    }

    public function getMaxLengthMm(): ?int
    {
        return $this->maxLengthMm;
    }

    public function getMaxWidthMm(): ?int
    {
        return $this->maxWidthMm;
    }

    public function getMaxHeightMm(): ?int
    {
        return $this->maxHeightMm;
    }

    public function getMaxDeclaredValue(): ?float
    {
        return $this->maxDeclaredValue;
    }
}

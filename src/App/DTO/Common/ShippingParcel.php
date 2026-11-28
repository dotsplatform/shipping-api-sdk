<?php

/**
 * Description of ShippingParcel.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Common;

use Dots\Data\DTO;

class ShippingParcel extends DTO
{
    protected int $weightGrams;

    protected int $lengthMm;

    protected int $widthMm;

    protected int $heightMm;

    protected string $cargoDescription;

    public function getWeightGrams(): int
    {
        return $this->weightGrams;
    }

    public function getLengthMm(): int
    {
        return $this->lengthMm;
    }

    public function getWidthMm(): int
    {
        return $this->widthMm;
    }

    public function getHeightMm(): int
    {
        return $this->heightMm;
    }

    public function getCargoDescription(): string
    {
        return $this->cargoDescription;
    }
}

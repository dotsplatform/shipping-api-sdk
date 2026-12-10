<?php

/**
 * Description of ShippingSeat.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Common;

use Dots\Data\DTO;

class ShippingSeat extends DTO
{
    protected int $weightGrams;

    protected int $lengthMm;

    protected int $widthMm;

    protected int $heightMm;

    /**
     * @return ShippingSeat[]
     */
    public static function fromList(array $rows): array
    {
        $seats = [];
        foreach ($rows as $row) {
            if ($row instanceof self) {
                $seats[] = $row;
                continue;
            }

            if (! is_array($row)) {
                continue;
            }

            $seats[] = self::fromArray($row);
        }

        return $seats;
    }

    /**
     * @param  ShippingSeat[]  $seats
     */
    public static function toRows(array $seats): array
    {
        $rows = [];
        foreach ($seats as $seat) {
            $rows[] = $seat->toArray();
        }

        return $rows;
    }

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
}

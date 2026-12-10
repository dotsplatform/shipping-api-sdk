<?php

/**
 * Description of ShipmentRecipient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShipmentRecipient extends DTO
{
    protected string $lastName = '';

    protected string $firstName = '';

    protected ?string $middleName = null;

    protected string $phone = '';

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }
}

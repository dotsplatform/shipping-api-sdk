<?php

/**
 * Description of SenderCounterparty.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class SenderCounterparty extends DTO
{
    protected string $id = '';

    protected string $name = '';

    /** @var array<mixed> raw `{id, name, phone}` rows as returned by the service */
    protected array $contacts = [];

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return SenderContact[]
     */
    public function getContacts(): array
    {
        $contacts = [];
        foreach ($this->contacts as $contact) {
            if (! is_array($contact)) {
                continue;
            }

            $contacts[] = SenderContact::fromArray($contact);
        }

        return $contacts;
    }
}

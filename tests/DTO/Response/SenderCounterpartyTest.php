<?php

/**
 * Description of SenderCounterpartyTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Tests\DTO\Response;

use Dotsplatform\ShippingApiSdk\DTO\Response\SenderCounterparty;
use PHPUnit\Framework\TestCase;

class SenderCounterpartyTest extends TestCase
{
    public function testGetContactsExpectsBrokenRowsSkipped(): void
    {
        $counterparty = SenderCounterparty::fromArray([
            'id' => 'counterparty-ref',
            'name' => 'ФОП Шевченко',
            'contacts' => [
                'broken-row',
                ['id' => 'contact-ref', 'name' => 'Тарас Шевченко', 'phone' => '380631234567'],
            ],
        ]);

        $contacts = $counterparty->getContacts();

        $this->assertCount(1, $contacts);
        $this->assertSame('contact-ref', $contacts[0]->getId());
    }
}

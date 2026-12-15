<?php

/**
 * Description of CompanyIntegrationCheck.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class CompanyIntegrationCheck extends DTO
{
    /** @var array<mixed> raw `{code, status, reason, companyAddressId, message}` rows as returned by the service */
    protected array $items = [];

    /**
     * @return CompanyIntegrationCheckItem[]
     */
    public function getItems(): array
    {
        $items = [];
        foreach ($this->items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $items[] = CompanyIntegrationCheckItem::fromArray($item);
        }

        return $items;
    }
}

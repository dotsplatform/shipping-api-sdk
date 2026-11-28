<?php

/**
 * Description of SearchSettlementsParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Params;

use Dots\Data\DTO;

class SearchSettlementsParams extends DTO
{
    protected string $query;

    protected ?int $limit = null;

    public function getQuery(): string
    {
        return $this->query;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray(), fn ($value) => $value !== null);
    }
}

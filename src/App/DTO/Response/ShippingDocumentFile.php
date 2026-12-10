<?php

/**
 * Description of ShippingDocumentFile.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bohdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\ShippingApiSdk\DTO\Response;

use Dots\Data\DTO;

class ShippingDocumentFile extends DTO
{
    protected string $contents = '';

    protected string $contentType = '';

    protected string $fileName = '';

    public function getContents(): string
    {
        return $this->contents;
    }

    public function getContentType(): string
    {
        return $this->contentType;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }
}

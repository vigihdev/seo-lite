<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\ImageSimpleInterface;

final class ImageSimpleDto implements ImageSimpleInterface
{
    public function __construct(
        private readonly string $imageUrl,
    ) {}

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }
}

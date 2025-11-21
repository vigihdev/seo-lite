<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AuthorInterface;

final class AuthorDto implements AuthorInterface
{
    public function __construct(
        private readonly string $name,
        private readonly string $url,
        private readonly string $type = 'Person'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUrl(): string
    {
        return $this->url;
    }
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\SeoMetaInterface;

final class SeoMetaDto implements SeoMetaInterface
{
    public function __construct(
        private readonly string $title,
        private readonly string $description,
        private readonly string $keyword,
        private readonly string $author,
    ) {}

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKeyword(): string
    {
        return $this->keyword;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }
}

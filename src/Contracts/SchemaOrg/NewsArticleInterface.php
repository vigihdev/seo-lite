<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface NewsArticleInterface
{
    public function getHeadline(): string;

    /**
     * @return string[]
     */
    public function getImage(): array;

    public function getDatePublished(): string;

    public function getDateModified(): string;

    /**
     * @return AuthorInterface[]
     */
    public function getAuthor(): array;
}

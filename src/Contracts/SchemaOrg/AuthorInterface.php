<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface AuthorInterface
{
    public function getType(): string; // "Person" or "Organization"
    public function getName(): string;
    public function getUrl(): string;
}

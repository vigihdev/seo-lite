<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface BrandInterface
{
    public function getType(): string;
    public function getName(): string;
}

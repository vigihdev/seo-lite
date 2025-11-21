<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface LocationFeatureSpecificationInterface
{
    public function getType(): string;
    public function getName(): string;
    public function getValue(): bool;
}

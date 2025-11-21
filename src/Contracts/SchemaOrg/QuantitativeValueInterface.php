<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface QuantitativeValueInterface
{
    public function getType(): string;
    public function getValue(): int|float;
    public function getUnitCode(): ?string;
}

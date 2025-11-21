<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface BedDetailsInterface
{
    public function getType(): string;
    public function getNumberOfBeds(): int;
    public function getTypeOfBed(): string;
}

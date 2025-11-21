<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface RatingInterface
{
    public function getType(): string;
    public function getRatingValue(): int|float;
    public function getBestRating(): int;
}

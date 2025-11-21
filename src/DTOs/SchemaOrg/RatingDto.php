<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\RatingInterface;

final class RatingDto implements RatingInterface
{
    public function __construct(
        private readonly int|float $ratingValue,
        private readonly int $bestRating,
        private readonly string $type = 'Rating'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getRatingValue(): int|float
    {
        return $this->ratingValue;
    }

    public function getBestRating(): int
    {
        return $this->bestRating;
    }
}

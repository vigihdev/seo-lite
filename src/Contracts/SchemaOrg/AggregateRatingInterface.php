<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface AggregateRatingInterface
{
    public function getRatingValue(): float;
    public function getRatingCount(): int;
    public function getReviewCount(): int;
    public function getWorstRating(): int;
    public function getBestRating(): int;
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface ReviewInterface
{
    public function getType(): string;
    public function getReviewRating(): RatingInterface;
    public function getAuthor(): AuthorInterface;
    public function getReviewBody(): string;
    public function getDatePublished(): string;
    public function getContentReferenceTime(): string;
}

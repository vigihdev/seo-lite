<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AuthorInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\RatingInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\ReviewInterface;

final class ReviewDto implements ReviewInterface
{
    /**
     *
     * @param RatingDto $reviewRating
     * @param AuthorDto $author
     * @param string $reviewBody
     * @param string $datePublished
     * @param string $contentReferenceTime
     * @return void
     */
    public function __construct(
        private readonly RatingInterface $reviewRating,
        private readonly AuthorInterface $author,
        private readonly string $reviewBody,
        private readonly string $datePublished,
        private readonly string $contentReferenceTime,
        private readonly string $type = 'Review'
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getReviewRating(): RatingInterface
    {
        return $this->reviewRating;
    }

    public function getAuthor(): AuthorInterface
    {
        return $this->author;
    }

    public function getReviewBody(): string
    {
        return $this->reviewBody;
    }

    public function getDatePublished(): string
    {
        return $this->datePublished;
    }

    public function getContentReferenceTime(): string
    {
        return $this->contentReferenceTime;
    }
}

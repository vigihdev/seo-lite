<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\OpenGraph;

use Vigihdev\WpSeoLite\Contracts\OpenGraph\TwitterCardInterface;

final class TwitterCardDto implements TwitterCardInterface
{
    public function __construct(
        private readonly string $card,
        private readonly string $site,
        private readonly string $creator
    ) {}

    public function getCard(): string
    {
        return $this->card;
    }

    public function getSite(): string
    {
        return $this->site;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }
}

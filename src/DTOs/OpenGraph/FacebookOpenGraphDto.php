<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\OpenGraph;

use Vigihdev\WpSeoLite\Contracts\OpenGraph\FacebookOpenGraphInterface;

final class FacebookOpenGraphDto implements FacebookOpenGraphInterface
{

    public function __construct(
        private readonly string $app_id
    ) {}

    public function getAppId(): string
    {
        return $this->app_id;
    }
}

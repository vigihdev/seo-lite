<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Services;

interface DispatcherPostInterface
{
    public function buildForPost(int $postId): string;
}

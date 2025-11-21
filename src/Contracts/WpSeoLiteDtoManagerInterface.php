<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts;

use InvalidArgumentException;
use RuntimeException;

interface WpSeoLiteDtoManagerInterface
{

    /**
     *
     * @return object
     * @throws RuntimeException|InvalidArgumentException
     */
    public function transformerDto(string $name): object;

    /**
     * @return array<string> List of available service names
     */
    public function getAvailableServiceNames(): array;

    public function hasService(string $name): bool;
}

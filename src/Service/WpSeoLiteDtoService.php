<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Service;

use InvalidArgumentException;
use Vigihdev\WpSeoLite\Contracts\WpSeoLiteDtoInterface;

final class WpSeoLiteDtoService implements WpSeoLiteDtoInterface
{

    public function __construct(
        private readonly string $name,
        private readonly string $classDto,
        private readonly string $pathDto
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getClassDto(): string
    {
        return $this->classDto;
    }

    public function getPathDto(): string
    {
        return $this->pathDto;
    }
}

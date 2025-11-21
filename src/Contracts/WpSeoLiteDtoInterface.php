<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts;

interface WpSeoLiteDtoInterface
{
    public function getName(): string;
    public function getClassDto(): string;
    public function getPathDto(): string;
}

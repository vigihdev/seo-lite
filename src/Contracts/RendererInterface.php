<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts;

interface RendererInterface
{
    public function render(): string;
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\OpenGraph;

interface ImageInterface
{
    public function getType(): string;
    public function getWidth(): int;
    public function getHeight(): int;
}

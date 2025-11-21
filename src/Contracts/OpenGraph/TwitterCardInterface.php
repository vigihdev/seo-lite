<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\OpenGraph;

interface TwitterCardInterface
{
    public function getCard(): string;
    public function getSite(): string;
    public function getCreator(): string;
}

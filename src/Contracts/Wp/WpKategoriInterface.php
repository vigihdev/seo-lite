<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Wp;

interface WpKategoriInterface
{

    public function getName(): string;
    public function getUrl(): string;
    public function getSlug(): string;
}

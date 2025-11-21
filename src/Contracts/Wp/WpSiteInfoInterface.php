<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Wp;

interface WpSiteInfoInterface
{

    public function getUrl(): string;
    public function getDescription(): string;
    public function getTitle(): string;
}

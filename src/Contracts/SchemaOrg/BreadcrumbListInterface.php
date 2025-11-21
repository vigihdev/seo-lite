<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface BreadcrumbListInterface
{

    public function getPosition(): int;
    public function getName(): string;
    public function getItem(): string;
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface PotentialActionInterface
{
    public function getTarget(): string;
    public function getQueryInput(): string;
}

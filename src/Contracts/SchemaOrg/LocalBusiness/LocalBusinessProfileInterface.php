<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness;

interface LocalBusinessProfileInterface
{
    public function getName(): string;
    public function getDescription(): string;
    public function getUrl(): string;
    public function getTelephone(): string;
    public function getEmail(): string;
    public function getImage(): array;
    public function getPriceRange(): string;
}

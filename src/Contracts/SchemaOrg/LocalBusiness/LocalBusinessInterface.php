<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness;

interface LocalBusinessInterface
{
    public function getName(): string;
    public function getDescription(): string;
    public function getUrl(): string;
    public function getTelephone(): string;
    public function getEmail(): string;
    public function getAddress(): PostalAddressInterface;
    public function getGeo(): GeoCoordinatesInterface;
    public function getOpeningHours(): array;
    public function getPriceRange(): string;
}

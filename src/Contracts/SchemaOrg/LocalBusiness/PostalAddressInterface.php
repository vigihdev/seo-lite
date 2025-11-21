<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness;

interface PostalAddressInterface
{
    public function getStreetAddress(): string;
    public function getAddressLocality(): string;
    public function getAddressRegion(): ?string;
    public function getPostalCode(): string;
    public function getAddressCountry(): string;
}

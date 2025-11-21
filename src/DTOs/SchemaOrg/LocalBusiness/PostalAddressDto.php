<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg\LocalBusiness;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness\PostalAddressInterface;

final class PostalAddressDto implements PostalAddressInterface
{

    public function __construct(
        private readonly string $streetAddress,
        private readonly string $addressLocality,
        private readonly string $postalCode,
        private readonly string $addressCountry,
        private readonly ?string $addressRegion = null
    ) {}

    public function getStreetAddress(): string
    {
        return $this->streetAddress;
    }

    public function getAddressLocality(): string
    {
        return $this->addressLocality;
    }

    public function getAddressRegion(): ?string
    {
        return $this->addressRegion;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getAddressCountry(): string
    {
        return $this->addressCountry;
    }
}

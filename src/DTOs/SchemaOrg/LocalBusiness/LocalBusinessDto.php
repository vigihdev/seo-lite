<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg\LocalBusiness;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness\{GeoCoordinatesInterface, LocalBusinessInterface, PostalAddressInterface};

final class LocalBusinessDto implements LocalBusinessInterface
{

    public function __construct(
        private readonly string $name,
        private readonly string $description,
        private readonly string $url,
        private readonly string $telephone,
        private readonly string $email,
        private readonly PostalAddressInterface $address,
        private readonly GeoCoordinatesInterface $geo,
        private readonly array $openingHours,
        private readonly string $priceRange,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAddress(): PostalAddressInterface
    {
        return $this->address;
    }

    public function getGeo(): GeoCoordinatesInterface
    {
        return $this->geo;
    }

    public function getOpeningHours(): array
    {
        return $this->openingHours;
    }

    public function getPriceRange(): string
    {
        return $this->priceRange;
    }
}

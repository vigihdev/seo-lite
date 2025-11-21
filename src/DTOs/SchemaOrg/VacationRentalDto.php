<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AccommodationInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\AggregateRatingInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\BrandInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\PostalAddressInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\VacationRentalInterface;

final class VacationRentalDto implements VacationRentalInterface
{

    /**
     *
     * @param BrandDto $brand
     * @param AccommodationDto $containsPlace
     * @param PostalAddressDto $address
     * @param AggregateRatingDto $aggregateRating
     * @return void
     */
    public function __construct(
        private readonly string $additionalType,
        private readonly BrandInterface $brand,
        private readonly AccommodationInterface $containsPlace,
        private readonly string $identifier,
        private readonly string $latitude,
        private readonly string $longitude,
        private readonly string $name,
        private readonly PostalAddressInterface $address,
        private readonly AggregateRatingInterface $aggregateRating,
        private readonly array $image,
        private readonly string $checkinTime,
        private readonly string $checkoutTime,
        private readonly string $description,
        private readonly array $knowsLanguage,
        private readonly array $review,
        private readonly string $context = 'https://schema.org',
        private readonly string $type = 'VacationRental'
    ) {}

    public function getContext(): string
    {
        return $this->context;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAdditionalType(): string
    {
        return $this->additionalType;
    }

    public function getBrand(): BrandInterface
    {
        return $this->brand;
    }

    public function getContainsPlace(): AccommodationInterface
    {
        return $this->containsPlace;
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function getLatitude(): string
    {
        return $this->latitude;
    }

    public function getLongitude(): string
    {
        return $this->longitude;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAddress(): PostalAddressInterface
    {
        return $this->address;
    }

    public function getAggregateRating(): AggregateRatingInterface
    {
        return $this->aggregateRating;
    }

    public function getImage(): array
    {
        return $this->image;
    }

    public function getCheckinTime(): string
    {
        return $this->checkinTime;
    }

    public function getCheckoutTime(): string
    {
        return $this->checkoutTime;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getKnowsLanguage(): array
    {
        return $this->knowsLanguage;
    }

    public function getReview(): array
    {
        return $this->review;
    }
}

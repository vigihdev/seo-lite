<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface VacationRentalInterface
{
    public function getContext(): string;
    public function getType(): string;
    public function getAdditionalType(): string;
    public function getBrand(): BrandInterface;
    public function getContainsPlace(): AccommodationInterface;
    public function getIdentifier(): string;
    public function getLatitude(): string;
    public function getLongitude(): string;
    public function getName(): string;
    public function getAddress(): PostalAddressInterface;
    public function getAggregateRating(): AggregateRatingInterface;

    /**
     * @return string[]
     */
    public function getImage(): array;

    public function getCheckinTime(): string;
    public function getCheckoutTime(): string;
    public function getDescription(): string;

    /**
     * @return string[]
     */
    public function getKnowsLanguage(): array;

    /**
     * @return ReviewInterface[]
     */
    public function getReview(): array;
}

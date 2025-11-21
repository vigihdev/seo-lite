<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface AccommodationInterface
{
    public function getType(): string;
    public function getAdditionalType(): string;

    /**
     * @return BedDetailsInterface[]
     */
    public function getBed(): array;

    public function getOccupancy(): QuantitativeValueInterface;

    /**
     * @return LocationFeatureSpecificationInterface[]
     */
    public function getAmenityFeature(): array;

    public function getFloorSize(): QuantitativeValueInterface;
    public function getNumberOfBathroomsTotal(): int;
    public function getNumberOfBedrooms(): int;
    public function getNumberOfRooms(): int;
}

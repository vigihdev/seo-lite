<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\DTOs\SchemaOrg\LocalBusiness;

use Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness\GeoCoordinatesInterface;

final class GeoCoordinatesDto implements GeoCoordinatesInterface
{

    public function __construct(
        private readonly float $latitude,
        private readonly float $longitude
    ) {}

    public function getLatitude(): float
    {
        return $this->latitude;
    }
    public function getLongitude(): float
    {
        return $this->longitude;
    }
}

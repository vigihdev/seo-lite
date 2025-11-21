<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness;

interface GeoCoordinatesInterface
{
    public function getLatitude(): float;
    public function getLongitude(): float;
}

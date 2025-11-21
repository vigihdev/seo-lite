<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg\LocalBusiness;

interface OpeningHoursSpecificationInterface
{
    public function getDayOfWeek(): string;
    public function getOpens(): string;
    public function getCloses(): string;
}

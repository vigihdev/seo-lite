<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface WebSiteInterface
{
    public function getName(): string;
    public function getDescription(): string;
    public function getUrl(): string;
    public function getPotentialAction(): ?PotentialActionInterface;
    public function getAlternateName(): ?string;
    public function getInLanguage(): ?string;
    public function getCopyrightYear(): ?string;
}

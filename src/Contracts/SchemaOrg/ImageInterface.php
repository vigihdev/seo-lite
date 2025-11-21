<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\SchemaOrg;

interface ImageInterface
{
    public function getImageUrl(): string;
    public function getWidth(): ?int;
    public function getHeight(): ?int;
    public function getCaption(): ?string;
}

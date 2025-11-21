<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Contracts\Wp;

interface WpPostInfoInterface
{

    public function getUrl(): string;
    public function getDatePublished(): string;
    public function getDateModified(): string;
    public function getAuthorPostsUrl(): string;
    public function getFeaturedImage(): ?string;
    public function getAuthorInfo(): ?WpAuthorInterface;
    public function getKategori(): ?WpKategoriInterface;
    public function getSiteInfo(): WpSiteInfoInterface;
}

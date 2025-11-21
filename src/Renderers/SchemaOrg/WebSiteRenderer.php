<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\SchemaOrg;

use Spatie\SchemaOrg\Schema;
use Vigihdev\WpSeoLite\Contracts\Renderers\WebSiteRendererInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\WebSiteInterface;
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\WebSiteDto;

final class WebSiteRenderer extends BaseSchemaOrgRenderer implements WebSiteRendererInterface
{

    /**
     *
     * @param WebSiteDto $webSite
     * @return void
     */
    public function __construct(
        private readonly WebSiteInterface $webSite
    ) {}


    public function render(): string
    {

        return Schema::webSite()
            ->setProperty('@id', $this->schemaIdGenerator('website'))
            ->name($this->webSite->getName())
            ->url($this->webSite->getUrl())
            ->description($this->webSite->getDescription())
            ->potentialAction(
                Schema::searchAction()
                    ->query($this->webSite->getPotentialAction()->getQueryInput())
                    ->target($this->webSite->getPotentialAction()->getTarget())
            )
            ->toScript();
    }
}

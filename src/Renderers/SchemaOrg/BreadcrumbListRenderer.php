<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\SchemaOrg;

use Spatie\SchemaOrg\Schema;
use Vigihdev\WpSeoLite\Contracts\Renderers\BreadcrumbListRendererInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\BreadcrumbListInterface;
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\BreadcrumbListDto;

final class BreadcrumbListRenderer extends BaseSchemaOrgRenderer implements BreadcrumbListRendererInterface
{

    /**
     * @param BreadcrumbListDto[] $items
     */
    public function __construct(
        private readonly array $items,
    ) {}


    public function render(): string
    {

        $breadcrumbs = [];
        foreach ($this->items as $item) {
            if ($item instanceof BreadcrumbListInterface) {
                $breadcrumbs[] = Schema::listItem()
                    ->position($item->getPosition())
                    ->name($item->getName())
                    ->item($item->getItem());
            }
        }

        return Schema::breadcrumbList()
            ->setProperty('@id', $this->schemaIdGenerator('breadcrumbList'))
            ->itemListElement($breadcrumbs)
            ->toScript();
    }
}

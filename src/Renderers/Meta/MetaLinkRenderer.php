<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\MetaLinkInterface;
use Vigihdev\WpSeoLite\Contracts\RendererInterface;
use Vigihdev\WpSeoLite\DTOs\Meta\MetaLinkDto;
use Yiisoft\Html\Tag\Link;

final class MetaLinkRenderer implements RendererInterface
{

    /**
     *
     * @param MetaLinkDto[] $items
     * @return void
     */
    public function __construct(
        private readonly array $items
    ) {}


    public function render(): string
    {

        $itemsHtml = [];
        foreach ($this->items as $item) {
            if ($item instanceof MetaLinkInterface) {
                $link = Link::tag()
                    ->rel($item->getRel())
                    ->href($item->getHref());

                if (!empty($item->getType())) {
                    $link = $link->type($item->getType());
                }
                $itemsHtml[] = $link->render();
            }
        }

        return implode(PHP_EOL, $itemsHtml);
    }
}

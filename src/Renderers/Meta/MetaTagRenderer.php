<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\MetaTagInterface;
use Vigihdev\WpSeoLite\Contracts\RendererInterface;
use Vigihdev\WpSeoLite\DTOs\Meta\MetaTagDto;
use Yiisoft\Html\Tag\Meta;

final class MetaTagRenderer implements RendererInterface
{

    /**
     *
     * @param MetaTagDto[] $items
     * @return void
     */
    public function __construct(
        private readonly array $items
    ) {}

    public function render(): string
    {

        $itemsHtml = [];
        foreach ($this->items as $item) {
            if ($item instanceof MetaTagInterface) {
                $itemsHtml[] = Meta::tag()
                    ->name($item->getName())
                    ->content($item->getContent())
                    ->render();
            }
        }

        return implode(PHP_EOL, $itemsHtml);
    }
}

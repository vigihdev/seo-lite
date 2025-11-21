<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\Meta;

use Vigihdev\WpSeoLite\Contracts\Meta\SeoMetaInterface;
use Vigihdev\WpSeoLite\Contracts\RendererInterface;
use Vigihdev\WpSeoLite\DTOs\Meta\SeoMetaDto;
use Yiisoft\Html\Tag\Meta;
use Yiisoft\Html\Tag\Title;

final class SeoMetaRenderer implements RendererInterface
{

    /**
     *
     * @param SeoMetaDto $item
     * @return void
     */
    public function __construct(
        private readonly SeoMetaInterface $item
    ) {}

    public function render(): string
    {

        return implode(PHP_EOL, [
            Title::tag()->content($this->item->getTitle())->render(),
            Meta::tag()->name('description')->content($this->item->getDescription())->render(),
            Meta::tag()->name('keyword')->content($this->item->getKeyword())->render(),
            Meta::tag()->name('author')->content($this->item->getAuthor())->render(),
        ]);
    }
}

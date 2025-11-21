<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\OpenGraph;

use Opengraph\Writer;
use Vigihdev\WpSeoLite\Contracts\OpenGraph\{FacebookOpenGraphInterface, OpenGraphInterface, TwitterCardInterface};
use Vigihdev\WpSeoLite\Contracts\RendererInterface;
use Vigihdev\WpSeoLite\DTOs\OpenGraph\{FacebookOpenGraphDto, OpenGraphDto, TwitterCardDto};
use Yiisoft\Html\Tag\Meta;

final class OpenGraphRenderer implements RendererInterface
{

    /**
     *
     * @param OpenGraphDto $openGraph
     * @param FacebookOpenGraphDto $facebook
     * @param TwitterCardDto $twitter
     * @return void
     */
    public function __construct(
        private readonly OpenGraphInterface $openGraph,
        private readonly FacebookOpenGraphInterface $facebook,
        private readonly TwitterCardInterface $twitter,

    ) {}

    public function render(): string
    {
        $twitter_ = implode(PHP_EOL, [
            Meta::tag()->name('twitter:card')->content($this->twitter->getCard())->render(),
            Meta::tag()->name('twitter:site')->content($this->twitter->getSite())->render(),
            Meta::tag()->name('twitter:creator')->content($this->twitter->getCreator())->render(),
            Meta::tag()->name('twitter:title')->content($this->openGraph->getTitle())->render(),
            Meta::tag()->name('twitter:description')->content($this->openGraph->getDescription())->render(),
            Meta::tag()->name('twitter:image')->content($this->openGraph->getImageUrl())->render(),
        ]);

        $writer = new Writer();
        $writer->clear();
        $writer->append(Writer::OG_URL, $this->openGraph->getUrl());
        $writer->append(Writer::OG_TYPE, $this->openGraph->getType());
        $writer->append(Writer::OG_TITLE, $this->openGraph->getTitle());
        $writer->append(Writer::OG_DESCRIPTION, $this->openGraph->getDescription());
        $writer->append(Writer::OG_IMAGE, $this->openGraph->getImageUrl());

        return implode(PHP_EOL, [
            $twitter_,
            $writer->render(''),
        ]);
    }
}

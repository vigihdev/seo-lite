<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\SchemaOrg;

use Spatie\SchemaOrg\Schema;
use Vigihdev\WpSeoLite\Contracts\Renderers\NewsArticleRendererInterface;
use Vigihdev\WpSeoLite\Contracts\SchemaOrg\NewsArticleInterface;
use Vigihdev\WpSeoLite\DTOs\SchemaOrg\NewsArticleDto;

final class NewsArticleRenderer extends BaseSchemaOrgRenderer implements NewsArticleRendererInterface
{

    /**
     *
     * @param NewsArticleDto $newsArticle
     * @return void
     */
    public function __construct(
        private readonly NewsArticleInterface $newsArticle
    ) {}


    public function render(): string
    {

        $news = $this->newsArticle;
        $authors = $news->getAuthor();
        $schema = Schema::newsArticle()
            ->setProperty('@id', $this->schemaIdGenerator('newsArticle'))
            ->headline($news->getHeadline())
            ->datePublished($news->getDatePublished())
            ->dateModified($news->getDateModified())
            ->author(
                array_map(
                    fn($author) => Schema::person()->name($author->getName())->url($author->getUrl()),
                    $authors
                )
            )
            ->image($news->getImage());

        return $schema->toScript();
    }
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Renderers\SchemaOrg;


abstract class BaseSchemaOrgRenderer
{


    protected function schemaIdGenerator(string $id, ?string $base = null): string
    {
        $baseUrl = $base ? rtrim($base, '/') : rtrim(home_url(), '/');
        $normalizedId = ltrim($id, "#/");

        return "{$baseUrl}#{$normalizedId}";
    }
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Service;

use InvalidArgumentException;
use RuntimeException;
use Serializer\Factory\JsonTransformerFactory;
use Symfony\Component\Filesystem\Path;

final class TransformerWpSeoLiteDtoService
{

    /**
     *
     * @return mixed
     * @throws RuntimeException|InvalidArgumentException
     */
    public static function create(string $classDto, string $pathDto): mixed
    {
        $file = Path::isRelative($pathDto) ?
            Path::join(getcwd() ?? '', $pathDto) : $pathDto;

        if (!is_file($file)) {
            throw new RuntimeException(
                sprintf('File "%s" tidak ditemukan', $file)
            );
        }

        try {
            return JsonTransformerFactory::create($classDto)
                ->transformWithFile($file);
        } catch (\Exception $e) {
            throw new RuntimeException(
                sprintf('Gagal transform data untuk class "%s": %s', $classDto, $e->getMessage()),
                0,
                $e
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace Vigihdev\WpSeoLite\Service;

use InvalidArgumentException;
use RuntimeException;
use Serializer\Factory\JsonTransformerFactory;
use Symfony\Component\Filesystem\Path;
use Vigihdev\WpSeoLite\Contracts\WpSeoLiteDtoInterface;
use Vigihdev\WpSeoLite\Contracts\WpSeoLiteDtoManagerInterface;

final class WpSeoLiteDtoManagerService implements WpSeoLiteDtoManagerInterface
{

    private array $dtoConfigs = [];

    /**
     * @param iterable<int,WpSeoLiteDtoInterface> $dtoConfigs
     */
    public function __construct(iterable $dtoConfigs)
    {
        if (is_array($dtoConfigs)) {
            $this->dtoConfigs = $dtoConfigs;
            return;
        }

        if ($dtoConfigs instanceof \Traversable) {
            $this->dtoConfigs = iterator_to_array($dtoConfigs);
        }
    }

    /**
     * @throws RuntimeException|InvalidArgumentException
     */
    public function transformerDto(string $name): object
    {
        $dtoService = $this->getDtoService($name);

        if (!$dtoService) {
            throw new InvalidArgumentException(
                sprintf(
                    'DTO Service "%s" tidak tersedia. Service yang tersedia: %s',
                    $name,
                    implode(', ', $this->getAvailableServiceNames())
                )
            );
        }

        $file = Path::isRelative($dtoService->getPathDto())
            ? Path::join(getcwd() ?: '', $dtoService->getPathDto())
            : $dtoService->getPathDto();

        if (!is_file($file)) {
            throw new RuntimeException(
                sprintf('File config "%s" tidak ditemukan untuk service "%s"', $file, $name)
            );
        }

        try {
            return JsonTransformerFactory::create($dtoService->getClassDto())
                ->transformWithFile($file);
        } catch (\Exception $e) {
            throw new RuntimeException(
                sprintf('Gagal transform data untuk service "%s": %s', $name, $e->getMessage()),
                0,
                $e
            );
        }
    }

    public function getAvailableServiceNames(): array
    {
        return array_map(
            fn(WpSeoLiteDtoInterface $service) => $service->getName(),
            $this->dtoConfigs
        );
    }

    public function hasService(string $name): bool
    {
        return $this->getDtoService($name) !== null;
    }

    private function getDtoService(string $name): ?WpSeoLiteDtoInterface
    {
        foreach ($this->dtoConfigs as $dtoService) {
            if ($dtoService->getName() === $name) {
                return $dtoService;
            }
        }
        return null;
    }
}

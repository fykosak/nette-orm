<?php

declare(strict_types=1);

namespace Fykosak\NetteORM;

use Fykosak\NetteORM\Service\Service;

/**
 * @phpstan-template TModel of Model\Model
 * @phpstan-import-type ColumnDoc from ModelRelationsParser
 */
readonly class MapperItem
{
    /**
     * @phpstan-param array<string, ColumnDoc> $modelDoc
     * @phpstan-param class-string<TModel> $modelClassName
     * @phpstan-param class-string<Service<TModel>> $serviceClassName
     */
    public function __construct(
        public string $table,
        public string $modelClassName,
        public string $serviceClassName,
        public array $modelDoc,
    ) {
    }
}

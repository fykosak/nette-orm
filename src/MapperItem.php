<?php

declare(strict_types=1);

namespace Fykosak\NetteORM;

use Fykosak\NetteORM\Model\Model;
use Fykosak\NetteORM\ModelDoc\ColumnDoc;
use Fykosak\NetteORM\ModelDoc\ReferencedItem;
use Fykosak\NetteORM\Service\Service;

/**
 * @phpstan-template TModel of Model
 */
readonly class MapperItem
{
    /**
     * @phpstan-param array<string, ColumnDoc> $modelDoc
     * @phpstan-param class-string<TModel> $modelClassName
     * @phpstan-param class-string<Service<TModel>> $serviceClassName
     * @phpstan-param array<string,ReferencedItem<Model>> $referenced
     */
    public function __construct(
        public string $table,
        public string $modelClassName,
        public string $serviceClassName,
        public array $modelDoc,
        public array $referenced,
    ) {
    }
}

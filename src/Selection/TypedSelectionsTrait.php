<?php

declare(strict_types=1);

namespace Fykosak\NetteORM\Selection;

use Fykosak\NetteORM\Mapper;
use Fykosak\NetteORM\MapperItem;
use Fykosak\NetteORM\Model\Model;

/**
 * @template TModel of Model
 */
trait TypedSelectionsTrait
{
    protected Mapper $mapper;

    /**
     * @phpstan-return TypedGroupedSelection<Model>
     * @phpstan-ignore method.childReturnType
     */
    protected function createGroupedSelectionInstance(string $table, string $column): TypedGroupedSelection
    {
        /** @phpstan-ignore return.type */
        return new TypedGroupedSelection(
            $this->mapper,
            $this->explorer,
            $this->conventions,
            $table,
            $column,
            $this
        );
    }

    /**
     * @phpstan-return TypedSelection<Model>
     * @phpstan-ignore method.childReturnType
     */
    public function createSelectionInstance(?string $table = null): TypedSelection
    {
        /** @phpstan-ignore return.type */
        return new TypedSelection(
            $this->mapper,
            $this->explorer,
            $this->conventions,
            $table ?? $this->name
        );
    }

    /**
     * @return TModel
     * @phpstan-param array<mixed> $row
     * @throws \Exception
     * @phpstan-ignore method.childReturnType
     */
    protected function createRow(array $row): Model
    {
        /** @var MapperItem<TModel> $def */
        $def = $this->mapper->getByTable($this->name);
        $className = $def->modelClassName;
        return new $className($row, $this->mapper, $this);
    }

    public function unsetRefCache(): void
    {
        $this->refCache = [];
    }
}

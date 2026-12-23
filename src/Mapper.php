<?php

declare(strict_types=1);

namespace Fykosak\NetteORM;

use Fykosak\NetteORM\Model\DummyModel;
use Fykosak\NetteORM\Model\Model;
use Fykosak\NetteORM\Service\DummyService;
use Fykosak\NetteORM\Service\Service;
use Throwable;

/**
 * @template TModel of Model
 * @phpstan-import-type ColumnDoc from ModelRelationsParser
 */
class Mapper
{
    /**
     * @var array<string,MapperItem<TModel>>
     */
    private array $byTable = [];
    /**
     * @var array<string,MapperItem<TModel>>
     */
    private array $byModel = [];

    public function __construct(
        public readonly bool $validate = false
    ) {
    }

    /**
     * @throws Throwable
     * @phpstan-param class-string<TModel> $model
     * @phpstan-param class-string<Service<TModel>> $service
     */
    public function addDefinition(string $table, string $model, string $service): void
    {
        if (isset($this->byTable[$table])) {
            throw new \Exception();
        }
        $modelReflection = new \ReflectionClass($model);
        $item = new MapperItem(
            $table,
            $model,
            $service,
            ModelRelationsParser::parseModelDoc($modelReflection),
        );
        $this->byTable[$table] = $item;
        $this->byModel[$model] = $item;
    }

    /**
     * @param class-string<TModel> $modelClassName
     * @phpstan-return MapperItem<TModel>
     * @throws \Exception
     */
    public function getByModel(string $modelClassName): MapperItem
    {
        return $this->byModel[$modelClassName] ?? throw new \Exception('Deffinition not found');
    }

    /**
     * @phpstan-return MapperItem<TModel>
     * @throws \Exception
     */
    public function getByTable(string $table): MapperItem
    {
        return $this->byTable[$table] ?? $this->createDummyItem($table);
    }

    /**
     * @return MapperItem<TModel>
     * @note deffinition is missing hack
     */
    private function createDummyItem(string $table): MapperItem
    {
        /** @phpstan-ignore return.type */
        return new MapperItem(
            $table,
            DummyModel::class,
            DummyService::class,
            [],
        );
    }
}

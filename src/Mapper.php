<?php

declare(strict_types=1);

namespace Fykosak\NetteORM;

use Fykosak\NetteORM\Model\DummyModel;
use Fykosak\NetteORM\Model\Model;
use Fykosak\NetteORM\ModelDoc\ModelRelationsParser;
use Fykosak\NetteORM\Service\DummyService;
use Fykosak\NetteORM\Service\Service;
use Throwable;

class Mapper
{
    /**
     * @var array<string,MapperItem<never>>
     */
    private array $byTable = [];
    /**
     * @var array<string,MapperItem<never>>
     */
    private array $byModel = [];

    public function __construct(
        public readonly bool $validate = false
    ) {
    }

    /**
     * @throws Throwable
     * @phpstan-template TModel of Model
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
            [
                ...ModelRelationsParser::resolveReferencedProperties($modelReflection),
                ...ModelRelationsParser::resolveReferencedMethods($modelReflection)
            ],
        );
        /** @phpstan-ignore assign.propertyType */
        $this->byTable[$table] = $item;
        /** @phpstan-ignore assign.propertyType */
        $this->byModel[$model] = $item;
    }

    /**
     * @phpstan-template TModel of Model
     * @param class-string<TModel> $modelClassName
     * @phpstan-return MapperItem<TModel>
     * @throws \Exception
     */
    public function getByModel(string $modelClassName): MapperItem
    {
        return $this->byModel[$modelClassName] ?? throw new \Exception('Deffinition not found');
    }

    /**
     * @phpstan-return MapperItem<Model>
     * @throws \Exception
     */
    public function getByTable(string $table): MapperItem
    {
        return $this->byTable[$table] ?? $this->createDummyItem($table);
    }

    /**
     * @return MapperItem<Model>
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
            [],
        );
    }
}

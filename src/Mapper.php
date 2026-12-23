<?php

declare(strict_types=1);

namespace Fykosak\NetteORM;

use Fykosak\NetteORM\Model\Model;
use Fykosak\NetteORM\Service\Service;
use Throwable;

/**
 * @template TKey of string
 * @template TModel of Model
 * @phpstan-import-type ColumnDoc from ModelRelationsParser
 */
class Mapper
{
    /**
     * @phpstan-var array<TKey, array{
     *      modelDoc: array<string, ColumnDoc>,
     *      model: class-string<TModel>,
     *      service: class-string<Service<TModel>>
     *  }>
     */
    private array $map = [];

    public function __construct(
        public readonly bool $validate = false
    ) {
    }

    /**
     * @throws Throwable
     * @phpstan-param TKey $table
     * @phpstan-param class-string<TModel> $model
     * @phpstan-param class-string<Service<TModel>> $service
     */
    public function addDefinition(string $table, string $model, string $service): void
    {
        if (isset($this->map[$table])) {
            throw new \Exception();
        }
        $selfReflection = new \ReflectionClass($model);
        $this->map[$table] = [
            'modelDoc' => ModelRelationsParser::parseModelDoc($selfReflection),
            'model' => $model,
            'service' => $service,
        ];
    }

    /**
     * @param class-string<TModel> $modelClassName
     * @phpstan-return array{
     *        modelDoc: array<string, ColumnDoc>,
     *        model: class-string<TModel>,
     *        service: class-string<Service<TModel>>
     *    }
     * @throws \Exception
     */
    public function findByModel(string $modelClassName): array
    {
        foreach ($this->map as $value) {
            if ($value['model'] === $modelClassName) {
                return $value;
            }
        }
        throw new \Exception('Definition not found');
    }

    /**
     * @phpstan-param TKey $table
     * @phpstan-return array{
     *       modelDoc: array<string, ColumnDoc>,
     *       model: class-string<TModel>,
     *       service: class-string<Service<TModel>>
     *   }
     * @throws \Exception
     */
    public function getDefinition(string $table): array
    {
        return $this->map[$table] ?? throw new \Exception('Definition not found');
    }
}

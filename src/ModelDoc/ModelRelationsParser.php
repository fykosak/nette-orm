<?php

declare(strict_types=1);

namespace Fykosak\NetteORM\ModelDoc;

use Fykosak\NetteORM\Attributes\ReferencedFollow;
use Fykosak\NetteORM\Mapper;
use Fykosak\NetteORM\Model\Model;
use Nette\Utils\Reflection;
use Nette\Utils\Type;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;

class ModelRelationsParser
{
    /**
     * @template TModel of Model
     * @phpstan-param ReflectionClass<TModel> $modelReflection
     * @phpstan-return array<string,ColumnDoc>
     */
    public static function parseModelDoc(ReflectionClass $modelReflection): array
    {
        $doc = $modelReflection->getDocComment();
        if ($doc === false) {
            return [];
        }
        $properties = [];
        foreach (explode("\n", $doc) as $line) {
            $parts = explode(' ', trim($line));

            if (count($parts) !== 4) {
                continue;
            }
            [, $cmd, $returnString, $property] = $parts;
            if ($cmd !== '@property-read') {
                continue;
            }
            $property = substr($property, 1);
            $returnType = Type::fromString($returnString);
            if (!$returnType->isBuiltin() && $returnType->isSimple()) {
                if ($returnType->allows('null')) {
                    $returnType = Type::fromString(
                    /** @phpstan-ignore argument.type,argument.type */
                        '?' . Reflection::expandClassName($returnType->getSingleName(), $modelReflection)
                    );
                } else {
                    $returnType = Type::fromString(
                    /** @phpstan-ignore argument.type,argument.type */
                        Reflection::expandClassName($returnType->getSingleName(), $modelReflection)
                    );
                }
            }
            $properties[$property] = new ColumnDoc(
                $returnType,
                $property,
            );
        }
        return $properties;
    }

    /**
     * @throws ReflectionException
     * @template TModel of Model
     * @phpstan-param ReflectionClass<TModel> $model
     * @phpstan-return array<string,ReferencedItem<Model>>
     */
    public static function resolveReferencedMethods(ReflectionClass $model): array
    {
        $items = [];
        foreach ($model->getMethods() as $method) {
            $follow = false;
            foreach ($method->getAttributes() as $attribute) {
                $instance = $attribute->newInstance();
                if ($instance instanceof ReferencedFollow) {
                    $follow = true;
                }
            }
            if (!$follow) {
                continue;
            }
            /** @var ReflectionNamedType|null $returnType */
            $returnType = $method->getReturnType();
            if (is_null($returnType)) {
                continue;
            }
            foreach ($method->getParameters() as $parameter) {
                if (!$parameter->isOptional()) {
                    continue 2;
                }
            }

            if (in_array($returnType->getName(), ['self', 'static', 'parent'], true)) {
                continue;
            }

            $type = Type::fromString($returnType->getName());
            if (!$type->isClass()) {
                continue;
            }
            /** @phpstan-ignore argument.type */
            $itemReflection = new ReflectionClass($type->getSingleName());
            if (isset($items[$itemReflection->name])) {
                continue;
            }
            if ($itemReflection->isSubclassOf(Model::class)) {
                $items[$itemReflection->name] = new ReferencedItem(
                    ReferencedType::Method,
                    $method->getName(),
                    $itemReflection,
                    $returnType->allowsNull(),
                );
            }
        }
        return $items;
    }

    /**
     * @throws ReflectionException
     * @template TModel of Model
     * @phpstan-param ReflectionClass<TModel> $model
     * @phpstan-return array<string,ReferencedItem<Model>>
     */
    public static function resolveReferencedProperties(ReflectionClass $model): array
    {
        $properties = ModelRelationsParser::parseModelDoc($model);
        $items = [];
        foreach ($properties as $item) {
            if (!$item->type->isClass()) {
                continue;
            }
            /** @phpstan-ignore argument.type */
            $itemReflection = new ReflectionClass($item->type->getSingleName());
            if ($itemReflection->isSubclassOf(Model::class)) {
                $items[$itemReflection->name] = new ReferencedItem(
                    ReferencedType::Property,
                    $item->property,
                    $itemReflection,
                    $item->type->allows('null'),
                );
            }
        }
        return $items;
    }

    /**
     * @throws ReflectionException
     * @throws \Exception
     * @template TModel of Model
     * @template TRequestedModel of Model
     * @phpstan-param ReflectionClass<TModel> $model
     * @phpstan-param ReflectionClass<TRequestedModel> $requestedModel
     * @phpstan-param array<int,mixed> $classPath
     * @phpstan-return array<int,ReferencedItem<Model>>
     */
    public static function getPath(
        Mapper $mapper,
        ReflectionClass $model,
        ReflectionClass $requestedModel,
        array $classPath
    ): ?array {
        $items = $mapper->getByModel($model->getName())->referenced;
        if (isset($items[$requestedModel->getName()])) {
            return [$items[$requestedModel->getName()]];
        }
        $classPath[] = $model->getName();
        foreach ($items as $key => $item) {
            if (in_array($key, $classPath, true)) {
                continue;
            }
            $path = self::getPath($mapper, $item->reflection, $requestedModel, $classPath);
            if (isset($path)) {
                return [$item, ...$path];
            }
        }
        return null;
    }
}

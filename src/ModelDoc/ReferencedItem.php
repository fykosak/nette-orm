<?php

namespace Fykosak\NetteORM\ModelDoc;

use Fykosak\NetteORM\Model\Model;

/**
 * @phpstan-template TModel of Model
 */
readonly class ReferencedItem
{
    /**
     * @phpstan-param \ReflectionClass<TModel> $reflection
     */
    public function __construct(
        public ReferencedType $type,
        public string $accessor,
        public \ReflectionClass $reflection,
        public bool $nullable,
    ) {
    }
}

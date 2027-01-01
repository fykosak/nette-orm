<?php

namespace Fykosak\NetteORM\ModelDoc;

use Nette\Utils\Type;

readonly class ColumnDoc
{
    public function __construct(
        public Type $type,
        public string $property,
    ) {
    }
}

<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class BelongsToRelation
{
    public function __construct(
        public string $relatedModel,
        public ?string $foreignKey = null
    ) {}
}

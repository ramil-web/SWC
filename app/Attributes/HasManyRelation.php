<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class HasManyRelation
{
    public function __construct(
        public string $relatedModel
    ) {}
}

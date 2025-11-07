<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
class Fillable
{
    public function __construct(
        public string $field,
        public ?string $cast = null
    ) {}
}

<?php

namespace App\Traits;

use ReflectionClass;
use App\Attributes\Fillable;

trait LoadsAttributes
{
    protected function initializeLoadsAttributes()
    {
        $ref = new ReflectionClass(static::class);

        $fillable = [];
        $casts = [];

        foreach ($ref->getAttributes(Fillable::class) as $attr) {
            $instance = $attr->newInstance();

            $fillable[] = $instance->field;

            if ($instance->cast) {
                $casts[$instance->field] = $instance->cast;
            }
        }

        // Заполняем fillable
        if (!empty($fillable)) {
            $this->fillable = $fillable;
        }

        // Заполняем casts
        if (!empty($casts)) {
            $this->casts = array_merge($this->casts ?? [], $casts);
        }
    }
}

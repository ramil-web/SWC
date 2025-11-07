<?php

namespace App\Models;

use App\Attributes\Fillable;
use App\Attributes\HasManyRelation;
use App\Attributes\BelongsToRelation;
use App\Traits\LoadsAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('title')]
#[Fillable('description')]
#[Fillable('start_date', cast: 'datetime')]
#[Fillable('end_date', cast: 'datetime')]
#[Fillable('user_id', cast: 'integer')]
class Project extends Model
{
    use HasFactory, LoadsAttributes;

    #[BelongsToRelation(User::class, foreignKey: 'user_id')]
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    #[HasManyRelation(Task::class)]
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}

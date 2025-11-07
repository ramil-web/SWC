<?php

namespace App\Models;

use App\Attributes\BelongsToRelation;
use App\Attributes\Fillable;
use App\Traits\LoadsAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable('project_id', cast: 'integer')]
#[Fillable('user_id', cast: 'integer')]
#[Fillable('title')]
#[Fillable('description')]
#[Fillable('status')]
#[Fillable('due_date', cast: 'date')]
class Task extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LoadsAttributes;

    #[BelongsToRelation(Project::class, foreignKey: 'project_id')]
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    #[BelongsToRelation(User::class, foreignKey: 'user_id')]
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments')
            ->useDisk('public')
            ->singleFile();
    }

}

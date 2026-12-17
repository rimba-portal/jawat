<?php

declare(strict_types=1);

namespace Rimba\Position\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'type',
    'name',
    'description',
    'attributes',
])]
class JobRole extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'attributes' => 'array',
        ];
    }

    public function jobPositions(): BelongsToMany
    {
        return $this->belongsToMany(
            JobPosition::class,
            'job_position_roles',
            'job_role_id',
            'job_position_id',
        )->withTimestamps();
    }

    public function positionRoles(): HasMany
    {
        return $this->hasMany(
            JobPositionRole::class,
            'job_role_id',
        );
    }
}

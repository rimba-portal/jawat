<?php

declare(strict_types=1);

namespace Rimba\Position\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Rimba\Agreement\Models\Agreement;
use Rimba\Attributing\Traits\HasPersonAttributes;
use Rimba\Attributing\Traits\SeedsPersonAttributes;
use Rimba\Base\Contracts\AfterJsonSeed;
use Rimba\Hrm\Models\JobTitle;
use Rimba\Organization\Models\OrgUnit;

#[Fillable([
    'uuid',
    'job_title_id',
    'org_unit_id',
    'level',
    'status',
    'title',
    'description',
    'attributes',
])]
class JobPosition extends Model implements AfterJsonSeed
{
    use HasFactory;
    use HasPersonAttributes;
    use SeedsPersonAttributes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'job_contract_id' => 'integer',
            'org_unit_id' => 'integer',
            'attributes' => 'array',
        ];
    }

    public function jobTitle(): BelongsTo
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function orgUnit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class);
    }

    public function agreements(): MorphToMany
    {
        return $this->morphToMany(
            Agreement::class,
            'scopeable',
            'agreement_scopes'
        );
    }

    public function jobRoles(): BelongsToMany
    {
        return $this->belongsToMany(
            JobRole::class,
            'job_position_roles',
            'job_position_id',
            'job_role_id',
        )->withTimestamps();
    }

    public function positionRoles(): HasMany
    {
        return $this->hasMany(
            JobPositionRole::class,
            'job_position_id',
        );
    }
}

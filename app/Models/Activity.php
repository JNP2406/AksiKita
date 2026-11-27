<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $fillable = [
        'organization_profile_id',
        'title',
        'description',
        'category',
        'location',
        'activity_date',
        'start_time',
        'end_time',
        'quota',
        'minimum_age',
        'requirements',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'quota' => 'integer',
            'minimum_age' => 'integer',
        ];
    }

    public function organizationProfile(): BelongsTo
    {
        return $this->belongsTo(OrganizationProfile::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ActivityApplication::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ActivityReport::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationProfile extends Model
{
    protected $fillable = [
        'user_id',
        'organization_name',
        'description',
        'logo',
        'contact_phone',
        'address',
        'document_type',
        'document_number',
        'document_path',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'is_suspended' => 'boolean',
            'suspended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(OrganizationReview::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(OrganizationReport::class);
    }
}
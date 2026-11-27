<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ActivityApplication extends Model
{
    protected $fillable = [
        'activity_id',
        'volunteer_profile_id',
        'motivation',
        'requirement_answer',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'attendance_confirmed_at' => 'datetime',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function volunteerProfile(): BelongsTo
    {
        return $this->belongsTo(VolunteerProfile::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(OrganizationReview::class);
    }

    public function organizationReview(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(OrganizationReview::class);
    }
}
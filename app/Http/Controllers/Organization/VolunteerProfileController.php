<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\VolunteerProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VolunteerProfileController extends Controller
{
    public function show(
        Request $request,
        VolunteerProfile $volunteerProfile
    ): View {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        $hasApplied = $volunteerProfile->applications()
            ->whereHas('activity', function ($query) use ($organization) {
                $query->where(
                    'organization_profile_id',
                    $organization->id
                );
            })
            ->exists();

        abort_unless($hasApplied, 403);

        $volunteerProfile->load('user');

        $applications = $volunteerProfile->applications()
            ->whereHas('activity', function ($query) use ($organization) {
                $query->where(
                    'organization_profile_id',
                    $organization->id
                );
            })
            ->with('activity')
            ->latest()
            ->paginate(10);

        return view('organization.volunteers.show', compact(
            'volunteerProfile',
            'applications'
        ));
    }
}
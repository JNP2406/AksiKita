<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\ActivityApplication;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class OrganizationReviewController extends Controller
{
    public function store(
        Request $request,
        ActivityApplication $application
    ): RedirectResponse {
        $profile = $request->user()->volunteerProfile;

        abort_if(
            !$profile ||
            $application->volunteer_profile_id !== $profile->id,
            403
        );

        if ($application->status !== 'completed') {
            throw ValidationException::withMessages([
                'review' => __('volunteer.review_activity_not_completed_error'),
            ]);
        }

        if ($application->review()->exists()) {
            throw ValidationException::withMessages([
                'review' => __('volunteer.review_already_submitted_error'),
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        $organization = $application->activity->organizationProfile;

        $application->review()->create([
            'organization_profile_id' => $organization->id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
        ]);

        return redirect()
            ->route('volunteer.dashboard')
            ->with('success', __('volunteer.review_submitted_success'));
    }
}
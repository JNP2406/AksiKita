<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ActivityApplicationController extends Controller
{
    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'motivation' => ['nullable', 'string', 'max:2000'],
            'requirement_answer' => ['nullable', 'string', 'max:2000'],
        ]);

        $profile = $request->user()->volunteerProfile;

        abort_if(!$profile, 403);

        DB::transaction(function () use ($activity, $profile, $validated) {
            $activity = Activity::whereKey($activity->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $activity->status !== 'published' ||
                Carbon::parse($activity->activity_date)->isBefore(today())
            ) {
                throw ValidationException::withMessages([
                    'activity' => __('volunteer.application_unavailable_error'),
                ]);
            }

            if ($activity->organizationProfile->is_suspended) {
                throw ValidationException::withMessages([
                    'activity' => __('volunteer.application_organization_suspended_error'),
                ]);
            }

            if ($activity->minimum_age !== null) {
                if (!$profile->date_of_birth) {
                    throw ValidationException::withMessages([
                        'activity' => __('volunteer.application_birth_date_required_error'),
                    ]);
                }

                $age = Carbon::parse($profile->date_of_birth)->age;

                if ($age < $activity->minimum_age) {
                    throw ValidationException::withMessages([
                        'activity' => __('volunteer.application_minimum_age_error'),
                    ]);
                }
            }

            $alreadyApplied = $activity->applications()
                ->where('volunteer_profile_id', $profile->id)
                ->exists();

            if ($alreadyApplied) {
                throw ValidationException::withMessages([
                    'activity' => __('volunteer.application_already_applied_error'),
                ]);
            }

            $approvedCount = $activity->applications()
                ->whereIn('status', ['approved', 'completed'])
                ->count();

            if ($approvedCount >= $activity->quota) {
                throw ValidationException::withMessages([
                    'activity' => __('volunteer.application_quota_full_error'),
                ]);
            }

            $activity->applications()->create([
                'volunteer_profile_id' => $profile->id,
                'motivation' => $validated['motivation'] ?? null,
                'requirement_answer' => $validated['requirement_answer'] ?? null,
            ]);
        });

        return redirect()
            ->route('volunteer.dashboard')
            ->with('success', __('volunteer.application_submitted_success'));
    }
}
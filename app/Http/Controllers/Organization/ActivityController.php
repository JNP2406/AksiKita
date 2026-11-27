<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class ActivityController extends Controller
{
    public function create(): View
    {
        return view('organization.activities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        if ($organization->is_suspended) {
            return back()->withErrors([
                'activity' => __('organization.activity_create_suspended_error'),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'quota' => ['required', 'integer', 'min:1'],
            'minimum_age' => ['nullable', 'integer', 'between:1,120'],
            'requirements' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('activity-images', 'public');
        }

        try {
            $organization->activities()->create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'location' => $validated['location'],
                'activity_date' => $validated['activity_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'quota' => $validated['quota'],
                'minimum_age' => $validated['minimum_age'] ?? null,
                'requirements' => $validated['requirements'] ?? null,
                'image' => $imagePath,
            ]);
        } catch (\Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.activity_created_success'));
    }

    public function edit(Activity $activity): View
    {
        $organization = request()->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        return view('organization.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'activity' => __('organization.activity_update_suspended_error'),
            ]);
        }

        if ($activity->status !== 'draft' && $activity->applications()->exists()) {
            return back()->withErrors([
                'activity' => __('organization.activity_update_applications_error'),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'activity_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'quota' => ['required', 'integer', 'min:1'],
            'minimum_age' => ['nullable', 'integer', 'between:1,120'],
            'requirements' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $oldImage = $activity->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('activity-images', 'public');
        }

        try {
            $activity->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'location' => $validated['location'],
                'activity_date' => $validated['activity_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'quota' => $validated['quota'],
                'minimum_age' => $validated['minimum_age'] ?? null,
                'requirements' => $validated['requirements'] ?? null,
                'image' => $newImage ?? $oldImage,
            ]);
        } catch (\Throwable $exception) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.activity_updated_success'));
    }

    public function destroy(Request $request, Activity $activity): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'activity' => __('organization.activity_delete_suspended_error'),
            ]);
        }

        if ($activity->applications()->exists()) {
            return back()->withErrors([
                'activity' => __('organization.activity_delete_applications_error'),
            ]);
        }

        if ($activity->reports()->exists()) {
            return back()->withErrors([
                'activity' => __('organization.activity_delete_reports_error'),
            ]);
        }

        $imagePath = $activity->image;

        $activity->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.activity_deleted_success'));
    }

    public function publish(Request $request, Activity $activity): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->verification_status !== 'approved') {
            return back()->withErrors([
                'activity' => __('organization.activity_publish_verification_error'),
            ]);
        }

        if ($organization->is_suspended) {
            return back()->withErrors([
                'activity' => __('organization.activity_publish_suspended_error'),
            ]);
        }

        if ($activity->status !== 'draft') {
            return back()->withErrors([
                'activity' => __('organization.activity_publish_status_error'),
            ]);
        }

        if ($activity->activity_date->isBefore(today())) {
            return back()->withErrors([
                'activity' => __('organization.activity_publish_date_error'),
            ]);
        }

        $activity->status = 'published';
        $activity->save();

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.activity_published_success'));
    }

    public function complete(Request $request, Activity $activity): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'activity' => __('organization.activity_complete_suspended_error'),
            ]);
        }

        if ($activity->status !== 'published') {
            return back()->withErrors([
                'activity' => __('organization.activity_complete_status_error'),
            ]);
        }

        $activityEnd = Carbon::parse(
            $activity->activity_date->format('Y-m-d')
            . ' '
            . $activity->end_time
        );

        if (now()->lessThan($activityEnd)) {
            return back()->withErrors([
                'activity' => __('organization.activity_complete_time_error'),
            ]);
        }

        $activity->status = 'completed';
        $activity->save();

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.activity_completed_success'));
    }
}
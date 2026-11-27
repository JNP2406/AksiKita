<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\ActivityReport;

class ActivityReportController extends Controller
{
    public function create(Request $request, Activity $activity): View
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        return view('organization.reports.create', compact('activity'));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'report' => __('organization.report_create_suspended_error'),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'outcomes' => ['nullable', 'string'],
            'documentation_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $photoPath = null;

        if ($request->hasFile('documentation_photo')) {
            $photoPath = $request->file('documentation_photo')
                ->store('activity-reports', 'public');
        }

        try {
            $activity->reports()->create([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'outcomes' => $validated['outcomes'] ?? null,
                'documentation_photo' => $photoPath,
            ]);
        } catch (\Throwable $exception) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.report_created_success'));
    }

    public function edit(Request $request, ActivityReport $report): View
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $report->activity->organization_profile_id !== $organization->id,
            403
        );

        return view('organization.reports.edit', compact('report'));
    }

    public function update(
        Request $request,
        ActivityReport $report
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $report->activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'report' => __('organization.report_update_suspended_error'),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'outcomes' => ['nullable', 'string'],
            'documentation_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $oldPhoto = $report->documentation_photo;
        $newPhoto = null;

        if ($request->hasFile('documentation_photo')) {
            $newPhoto = $request->file('documentation_photo')
                ->store('activity-reports', 'public');
        }

        try {
            $report->update([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'outcomes' => $validated['outcomes'] ?? null,
                'documentation_photo' => $newPhoto ?? $oldPhoto,
            ]);
        } catch (\Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.report_updated_success'));
    }

    public function destroy(
        Request $request,
        ActivityReport $report
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $report->activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'report' => __('organization.report_delete_suspended_error'),
            ]);
        }

        $photoPath = $report->documentation_photo;

        $report->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.report_deleted_success'));
    }

    public function publish(
        Request $request,
        ActivityReport $report
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $report->activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->verification_status !== 'approved') {
            return back()->withErrors([
                'report' => __('organization.report_publish_verification_error'),
            ]);
        }

        if ($organization->is_suspended) {
            return back()->withErrors([
                'report' => __('organization.report_publish_suspended_error'),
            ]);
        }

        if ($report->activity->status !== 'completed') {
            return back()->withErrors([
                'report' => __('organization.report_publish_activity_error'),
            ]);
        }

        if ($report->status !== 'draft') {
            return back()->withErrors([
                'report' => __('organization.report_publish_status_error'),
            ]);
        }

        $report->status = 'published';
        $report->published_at = now();
        $report->save();

        return redirect()
            ->route('organization.dashboard')
            ->with('success', __('organization.report_published_success'));
    }
}
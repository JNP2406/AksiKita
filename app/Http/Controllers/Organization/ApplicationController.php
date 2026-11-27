<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityApplication;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function index(Request $request, Activity $activity): View
    {
        $organization = $request->user()->organizationProfile;

        abort_if(
            !$organization ||
            $activity->organization_profile_id !== $organization->id,
            403
        );

        $applications = $activity->applications()
            ->with('volunteerProfile.user')
            ->latest()
            ->paginate(10);

        $statusCounts = $activity->applications()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('organization.applications.index', compact(
            'activity',
            'applications',
            'statusCounts'
        ));
    }

    public function approve(
        Request $request,
        ActivityApplication $application
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        DB::transaction(function () use ($application, $organization) {
            $activity = Activity::whereKey($application->activity_id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $activity->organization_profile_id !== $organization->id,
                403
            );

            if ($organization->is_suspended) {
                throw ValidationException::withMessages([
                    'application' => __('organization.application_approve_suspended_error'),
                ]);
            }

            $application->refresh();

            if ($activity->status !== 'published') {
                throw ValidationException::withMessages([
                    'application' => __('organization.application_approve_activity_error'),
                ]);
            }

            if ($application->status !== 'pending') {
                throw ValidationException::withMessages([
                    'application' => __('organization.application_approve_status_error'),
                ]);
            }

            $approvedCount = $activity->applications()
                ->whereIn('status', ['approved', 'completed'])
                ->count();

            if ($approvedCount >= $activity->quota) {
                throw ValidationException::withMessages([
                    'application' => __('organization.application_approve_quota_error'),
                ]);
            }

            $application->status = 'approved';
            $application->reviewed_at = now();
            $application->save();
        });

        return back()->with(
            'success',
            __('organization.application_approved_success')
        );
    }

    public function reject(
        Request $request,
        ActivityApplication $application
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        $activity = $application->activity;

        abort_if(
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($organization->is_suspended) {
            return back()->withErrors([
                'application' => __('organization.application_reject_suspended_error'),
            ]);
        }

        if ($application->status !== 'pending') {
            return back()->withErrors([
                'application' => __('organization.application_reject_status_error'),
            ]);
        }

        $application->status = 'rejected';
        $application->reviewed_at = now();
        $application->save();

        return back()->with(
            'success',
            __('organization.application_rejected_success')
        );
    }

    public function assignTask(
        Request $request,
        ActivityApplication $application
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        if ($organization->is_suspended) {
            return back()->withErrors([
                'application' => __('organization.application_task_suspended_error'),
            ]);
        }

        $activity = $application->activity;

        abort_if(
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($application->status !== 'approved') {
            return back()->withErrors([
                'application' => __('organization.application_task_status_error'),
            ]);
        }

        $validated = $request->validate([
            'assigned_task' => ['required', 'string', 'max:1000'],
        ]);

        $application->assigned_task = $validated['assigned_task'];
        $application->save();

        return back()->with(
            'success',
            __('organization.application_task_saved_success')
        );
    }

    public function attendance(
        Request $request,
        ActivityApplication $application
    ): RedirectResponse {
        $organization = $request->user()->organizationProfile;

        abort_if(!$organization, 403);

        if ($organization->is_suspended) {
            return back()->withErrors([
                'attendance' => __('organization.application_attendance_suspended_error'),
            ]);
        }

        $activity = $application->activity;

        abort_if(
            $activity->organization_profile_id !== $organization->id,
            403
        );

        if ($activity->status !== 'completed') {
            return back()->withErrors([
                'attendance' => __('organization.application_attendance_activity_error'),
            ]);
        }

        if ($application->status !== 'approved') {
            return back()->withErrors([
                'attendance' => __('organization.application_attendance_status_error'),
            ]);
        }

        $validated = $request->validate([
            'attendance' => ['required', 'in:present,absent'],
        ]);

        $application->status = $validated['attendance'] === 'present'
            ? 'completed'
            : 'absent';

        $application->attendance_confirmed_at = now();
        $application->save();

        return back()->with(
            'success',
            __('organization.application_attendance_success')
        );
    }
}
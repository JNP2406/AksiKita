<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\DB;

class OrganizationVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = OrganizationProfile::with('user');

        if ($request->filled('status')) {
            $validated = $request->validate([
                'status' => [
                    'required',
                    'in:pending,approved,rejected',
                ],
            ]);

            $query->where(
                'verification_status',
                $validated['status']
            );
        }

        $organizations = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.organizations.index',
            compact('organizations')
        );
    }

    public function show(OrganizationProfile $organization): View
    {
        $organization->load('user');

        return view(
            'admin.organizations.show',
            compact('organization')
        );
    }

    public function approve(
        Request $request,
        OrganizationProfile $organization
    ): RedirectResponse {
        if ($organization->verification_status !== 'pending') {
            return back()->withErrors([
                'verification' => __('admin.verification_approve_status_error'),
            ]);
        }

        $organization->verification_status = 'approved';
        $organization->rejection_reason = null;
        $organization->verified_at = now();
        $organization->save();

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', __('admin.verification_approved_success'));
    }

    public function reject(
        Request $request,
        OrganizationProfile $organization
    ): RedirectResponse {
        if ($organization->verification_status !== 'pending') {
            return back()->withErrors([
                'verification' => __('admin.verification_reject_status_error'),
            ]);
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ]);

        $organization->verification_status = 'rejected';
        $organization->rejection_reason = $validated['rejection_reason'];
        $organization->verified_at = null;
        $organization->save();

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', __('admin.verification_rejected_success'));
    }

    public function document(
        OrganizationProfile $organization
    ): BinaryFileResponse {
        $path = $organization->document_path;

        abort_if(
            !$path || !Storage::disk('local')->exists($path),
            404,
            __('admin.verification_document_not_found')
        );

        return response()->file(
            Storage::disk('local')->path($path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="organization-document.pdf"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function suspend(
        Request $request,
        OrganizationProfile $organization
    ): RedirectResponse {
        if ($organization->is_suspended) {
            return back()->withErrors([
                'organization' => __('admin.organization_already_suspended_error'),
            ]);
        }

        if ($organization->verification_status !== 'approved') {
            return back()->withErrors([
                'organization' => __('admin.organization_suspend_verification_error'),
            ]);
        }

        $validated = $request->validate([
            'suspension_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $organization->is_suspended = true;
        $organization->suspension_reason = $validated['suspension_reason'];
        $organization->suspended_at = now();
        $organization->save();

        return redirect()
            ->route('admin.organizations.show', $organization)
            ->with('success', __('admin.organization_suspended_success'));
    }

    public function unsuspend(
        OrganizationProfile $organization
    ): RedirectResponse {
        if (!$organization->is_suspended) {
            return back()->withErrors([
                'organization' => __('admin.organization_not_suspended_error'),
            ]);
        }

        $organization->is_suspended = false;
        $organization->suspension_reason = null;
        $organization->suspended_at = null;
        $organization->save();

        return redirect()
            ->route('admin.organizations.show', $organization)
            ->with('success', __('admin.organization_unsuspended_success'));
    }

    public function destroy(
        Request $request,
        OrganizationProfile $organization
    ): RedirectResponse {
        $validated = $request->validate([
            'confirmation_name' => ['required', 'string'],
        ]);

        if ($validated['confirmation_name'] !== $organization->organization_name) {
            return back()->withErrors([
                'confirmation_name' => __('admin.organization_delete_confirmation_error'),
            ]);
        }

        $filesToDelete = [];

        DB::transaction(function () use ($organization, &$filesToDelete) {
            $organization = OrganizationProfile::whereKey($organization->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($organization->logo) {
                $filesToDelete['public'][] = $organization->logo;
            }

            if ($organization->document_path) {
                $filesToDelete['local'][] = $organization->document_path;
            }

            $relatedReports = \App\Models\OrganizationReport::query()
                ->where('organization_profile_id', $organization->id)
                ->orWhere('user_id', $organization->user_id)
                ->get();

            foreach ($relatedReports as $report) {
                if ($report->evidence_path) {
                    $filesToDelete['local'][] = $report->evidence_path;
                }

                $report->delete();
            }

            foreach ($organization->activities as $activity) {
                if ($activity->image) {
                    $filesToDelete['public'][] = $activity->image;
                }

                foreach ($activity->reports as $activityReport) {
                    if ($activityReport->documentation_photo) {
                        $filesToDelete['public'][] =
                            $activityReport->documentation_photo;
                    }
                }
            }

            $organization->user->delete();
        });

        foreach ($filesToDelete as $disk => $paths) {
            foreach (array_unique($paths) as $path) {
                Storage::disk($disk)->delete($path);
            }
        }

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', __('admin.organization_deleted_success'));
    }
}
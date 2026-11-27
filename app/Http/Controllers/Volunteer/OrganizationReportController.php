<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganizationReportController extends Controller
{
    public function store(
        Request $request,
        OrganizationProfile $organization
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => [
                'required',
                Rule::in([
                    'fraud',
                    'inappropriate_behavior',
                    'misleading_information',
                    'other',
                ]),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'evidence' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        abort_unless(
            $organization->verification_status === 'approved',
            404
        );

        $evidencePath = null;

        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')
                ->store('organization-report-evidence', 'local');
        }

        try {
            $request->user()->organizationReports()->create([
                'organization_profile_id' => $organization->id,
                'reason' => $validated['reason'],
                'description' => $validated['description'],
                'evidence_path' => $evidencePath,
            ]);
        } catch (\Throwable $exception) {
            if ($evidencePath) {
                Storage::disk('local')->delete($evidencePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('organizations.show', $organization)
            ->with(
                'success',
                __('volunteer.organization_report_submitted_success')
            );
    }
}
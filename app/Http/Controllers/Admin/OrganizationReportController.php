<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationReport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OrganizationReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:pending,reviewed,resolved,dismissed',
            ],
        ]);

        $query = OrganizationReport::with([
            'user',
            'organizationProfile',
        ]);

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $reports = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(OrganizationReport $report): View
    {
        $report->load([
            'user',
            'organizationProfile',
            'reviewer',
        ]);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(
        Request $request,
        OrganizationReport $report
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['reviewed', 'resolved', 'dismissed']),
            ],
            'admin_notes' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $allowedTransitions = [
            'pending' => ['reviewed'],
            'reviewed' => ['resolved', 'dismissed'],
        ];

        $allowedStatuses = $allowedTransitions[$report->status] ?? [];

        if (!in_array($validated['status'], $allowedStatuses, true)) {
            return back()->withErrors([
                'status' => __('admin.report_invalid_status_transition_error'),
            ]);
        }

        $report->status = $validated['status'];
        $report->admin_notes = $validated['admin_notes'];
        $report->reviewed_by = $request->user()->id;
        $report->reviewed_at = now();
        $report->save();

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', __('admin.report_status_updated_success'));
    }

    public function evidence(OrganizationReport $report): BinaryFileResponse
    {
        $path = $report->evidence_path;

        abort_if(
            !$path || !Storage::disk('local')->exists($path),
            404,
            __('admin.report_evidence_not_found_error')
        );

        $disk = Storage::disk('local');
        $mimeType = $disk->mimeType($path);

        abort_unless(
            in_array($mimeType, [
                'application/pdf',
                'image/jpeg',
                'image/png',
            ], true),
            415,
            __('admin.report_evidence_unsupported_format_error')
        );

        return response()->file(
            $disk->path($path),
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
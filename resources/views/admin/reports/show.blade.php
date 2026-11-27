@extends('layouts.app')

@section('title', __('admin.violation_report_details_title'))

@push('styles')
<style>
    .detail-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 45px 0;
    }

    .detail-heading {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .detail-label {
        font-size: 0.85rem;
        color: #888888;
        margin-bottom: 5px;
    }

    .detail-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-section-title {
        font-size: 1.3rem;
        font-weight: 800;
    }

    .report-status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 40px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .status-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .status-reviewed {
        background: #e4f1ff;
        color: #145e92;
    }

    .status-resolved {
        background: #e2f6e9;
        color: #176b3d;
    }

    .status-dismissed {
        background: #eeeeee;
        color: #555555;
    }

    .report-description {
        white-space: pre-line;
        overflow-wrap: anywhere;
        line-height: 1.8;
    }
</style>
@endpush

@section('content')

@php
    $statusLabels = [
        'pending' => __('admin.report_status_pending'),
        'reviewed' => __('admin.report_status_reviewed'),
        'resolved' => __('admin.report_status_resolved'),
        'dismissed' => __('admin.report_status_dismissed'),
    ];

    $reasonLabels = [
        'fraud' => __('admin.reason_fraud'),
        'inappropriate_behavior' => __('admin.reason_inappropriate_behavior'),
        'misleading_information' => __('admin.reason_misleading_information'),
        'other' => __('admin.reason_other'),
    ];

    $availableStatuses = match($report->status) {
        'pending' => [
            'reviewed' => __('admin.mark_as_reviewed')
        ],
        'reviewed' => [
            'resolved' => __('admin.mark_as_resolved'),
            'dismissed' => __('admin.dismiss_report'),
        ],
        default => [],
    };
@endphp

<section class="detail-header">
    <div class="container">

        <a
            href="{{ route('admin.reports.index') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('admin.back_to_reports') }}</span>
        </a>

        <p class="text-aksi fw-bold mt-2 mb-2">
            {{ __('admin.violation_report_number', [
                'id' => $report->id
            ]) }}
        </p>

        <h1 class="detail-heading mb-3">
            {{ $report->organizationProfile->organization_name }}
        </h1>

        <span class="report-status status-{{ $report->status }}">
            {{ $statusLabels[$report->status]
                ?? ucfirst($report->status) }}
        </span>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-7">

                <div class="detail-card">

                    <h2 class="detail-section-title mb-4">
                        {{ __('admin.report_information') }}
                    </h2>

                    <div class="row g-3">

                        <div class="col-sm-6">

                            <p class="detail-label">
                                {{ __('admin.reported_organization') }}
                            </p>

                            <p class="detail-value">
                                {{ $report->organizationProfile->organization_name }}
                            </p>

                        </div>

                        <div class="col-sm-6">

                            <p class="detail-label">
                                {{ __('admin.reported_by') }}
                            </p>

                            <p class="detail-value">
                                {{ $report->user->name }}
                            </p>

                        </div>

                        <div class="col-sm-6">

                            <p class="detail-label">
                                {{ __('admin.reason_label') }}
                            </p>

                            <p class="detail-value">
                                {{ $reasonLabels[$report->reason]
                                    ?? ucfirst($report->reason) }}
                            </p>

                        </div>

                        <div class="col-sm-6">

                            <p class="detail-label">
                                {{ __('admin.submitted_at') }}
                            </p>

                            <p class="detail-value">
                                {{ $report->created_at->format('d M Y, H:i') }}
                            </p>

                        </div>

                    </div>

                    <hr class="my-4">

                    <h3 class="h6 fw-bold mb-3">
                        {{ __('admin.report_description') }}
                    </h3>

                    <p class="report-description mb-0">
                        {{ $report->description }}
                    </p>

                </div>

                <div class="detail-card">

                    <h2 class="detail-section-title mb-3">
                        {{ __('admin.supporting_evidence') }}
                    </h2>

                    @if($report->evidence_path)

                        <p class="text-muted mb-3">
                            {{ __('admin.evidence_private_notice') }}
                        </p>

                        <a
                            href="{{ route('admin.reports.evidence', $report) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-aksi"
                        >
                            {{ __('admin.view_evidence') }}
                        </a>

                    @else

                        <p class="text-muted mb-0">
                            {{ __('admin.no_supporting_evidence') }}
                        </p>

                    @endif

                </div>

                <div class="detail-card">

                    <h2 class="detail-section-title mb-4">
                        {{ __('admin.admin_review_history') }}
                    </h2>

                    @if($report->reviewed_by)

                        <div class="mb-3">

                            <p class="detail-label">
                                {{ __('admin.reviewed_by') }}
                            </p>

                            <p class="detail-value">
                                {{ $report->reviewer?->name
                                    ?? __('admin.unknown_admin') }}
                            </p>

                        </div>

                        <div class="mb-3">

                            <p class="detail-label">
                                {{ __('admin.last_reviewed_at') }}
                            </p>

                            <p class="detail-value">
                                {{ $report->reviewed_at
                                    ? $report->reviewed_at->format('d M Y, H:i')
                                    : __('admin.not_available') }}
                            </p>

                        </div>

                        <div>

                            <p class="detail-label">
                                {{ __('admin.admin_notes') }}
                            </p>

                            <p class="report-description mb-0">
                                {{ $report->admin_notes
                                    ?: __('admin.no_admin_notes') }}
                            </p>

                        </div>

                    @else

                        <p class="text-muted mb-0">
                            {{ __('admin.report_not_reviewed') }}
                        </p>

                    @endif

                </div>

            </div>

            <div class="col-lg-5">

                <div class="detail-card">

                    <h2 class="detail-section-title mb-3">
                        {{ __('admin.status_management') }}
                    </h2>

                    @if(count($availableStatuses) > 0)

                        <p class="text-muted mb-4">
                            {{ __('admin.status_management_instruction') }}
                        </p>

                        <form
                            action="{{ route('admin.reports.update-status', $report) }}"
                            method="POST"
                            data-confirm-message="{{ __('admin.confirm_update_report_status') }}"
                            onsubmit="return confirm(this.dataset.confirmMessage)"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">

                                <label
                                    for="new-report-status"
                                    class="form-label fw-semibold"
                                >
                                    {{ __('admin.new_status') }}
                                </label>

                                <select
                                    id="new-report-status"
                                    name="status"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        {{ __('admin.select_action') }}
                                    </option>

                                    @foreach($availableStatuses as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            @selected(old('status') === $value)
                                        >
                                            {{ $label }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-4">

                                <label
                                    for="admin-notes"
                                    class="form-label fw-semibold"
                                >
                                    {{ __('admin.admin_notes') }}
                                </label>

                                <textarea
                                    id="admin-notes"
                                    name="admin_notes"
                                    class="form-control"
                                    rows="5"
                                    maxlength="5000"
                                    placeholder="{{ __('admin.admin_notes_placeholder') }}"
                                    required
                                >{{ old('admin_notes', $report->admin_notes) }}</textarea>

                                <p class="text-muted small mt-2 mb-0">
                                    {{ __('admin.max_notes_length') }}
                                </p>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-aksi w-100"
                            >
                                {{ __('admin.update_report_status') }}
                            </button>

                        </form>

                    @else

                        <div class="mb-3">

                            <span class="report-status status-{{ $report->status }}">
                                {{ $statusLabels[$report->status]
                                    ?? ucfirst($report->status) }}
                            </span>

                        </div>

                        <p class="text-muted mb-0">
                            {{ __('admin.report_final_status_notice') }}
                        </p>

                    @endif

                </div>

                <div class="detail-card">

                    <h2 class="detail-section-title mb-3">
                        {{ __('admin.related_organization') }}
                    </h2>

                    <p class="fw-bold mb-2">
                        {{ $report->organizationProfile->organization_name }}
                    </p>

                    <p class="text-muted small mb-4">
                        {{ __('admin.related_organization_description') }}
                    </p>

                    <a
                        href="{{ route('admin.organizations.show', $report->organizationProfile) }}"
                        class="btn btn-outline-aksi w-100"
                    >
                        {{ __('admin.view_organization') }}
                    </a>

                </div>

            </div>

        </div>
    </div>
</section>

@endsection
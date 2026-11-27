@extends('layouts.app')

@section('title', __('admin.violation_reports'))

@push('styles')
<style>
    .report-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 48px 0;
    }

    .report-heading {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
    }

    .report-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 24px;
    }

    .report-item {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 16px;
    }

    .report-title {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .report-meta {
        font-size: 0.9rem;
        color: #777777;
    }

    .report-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .report-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .report-reviewed {
        background: #e4f1ff;
        color: #145e92;
    }

    .report-resolved {
        background: #e2f6e9;
        color: #176b3d;
    }

    .report-dismissed {
        background: #eeeeee;
        color: #555555;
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
@endphp

<section class="report-header">
    <div class="container">

        <p class="text-aksi fw-bold mb-2">
            {{ __('admin.management_label') }}
        </p>

        <h1 class="report-heading mb-3">
            {{ __('admin.violation_reports') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('admin.violation_reports_description_page') }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <h2 class="h4 fw-bold mb-0">
                {{ __('admin.submitted_reports') }}
            </h2>

            <a
                href="{{ route('admin.dashboard') }}"
                class="btn btn-outline-aksi"
            >
                {{ __('admin.back_to_dashboard') }}
            </a>

        </div>

        <div class="report-card mb-4">

            <form
                action="{{ route('admin.reports.index') }}"
                method="GET"
            >

                <div class="row g-3 align-items-end">

                    <div class="col-md-8">

                        <label
                            for="report-status-filter"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.report_status') }}
                        </label>

                        <select
                            id="report-status-filter"
                            name="status"
                            class="form-select"
                        >

                            <option value="">
                                {{ __('admin.all_reports') }}
                            </option>

                            @foreach($statusLabels as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(request('status') === $value)
                                >
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-4 d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-aksi flex-fill"
                        >
                            {{ __('admin.apply_filter') }}
                        </button>

                        <a
                            href="{{ route('admin.reports.index') }}"
                            class="btn btn-light border"
                        >
                            {{ __('admin.reset') }}
                        </a>

                    </div>

                </div>

            </form>

        </div>

        <p class="text-muted small mb-3">
            {{ __('admin.reports_found', [
                'count' => $reports->total()
            ]) }}
        </p>

        @forelse($reports as $report)

            <div class="report-item">

                <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-3">

                    <div class="flex-grow-1">

                        <h3 class="report-title mb-2">
                            {{ $report->organizationProfile->organization_name }}
                        </h3>

                        <p class="report-meta mb-2">
                            <strong>
                                {{ __('admin.reported_by') }}:
                            </strong>
                            {{ $report->user->name }}
                        </p>

                        <p class="report-meta mb-2">
                            <strong>
                                {{ __('admin.reason_label') }}:
                            </strong>
                            {{ $reasonLabels[$report->reason]
                                ?? ucfirst($report->reason) }}
                        </p>

                        <p class="text-muted mb-3">
                            {{ \Illuminate\Support\Str::limit($report->description, 160) }}
                        </p>

                        <div class="d-flex align-items-center flex-wrap gap-3">

                            <span class="report-status report-{{ $report->status }}">
                                {{ $statusLabels[$report->status]
                                    ?? ucfirst($report->status) }}
                            </span>

                            <span class="report-meta">
                                {{ $report->created_at->format('d M Y, H:i') }}
                            </span>

                            @if($report->evidence_path)

                                <span class="report-meta">
                                    {{ __('admin.evidence_attached') }}
                                </span>

                            @endif

                        </div>

                    </div>

                    <a
                        href="{{ route('admin.reports.show', $report) }}"
                        class="btn btn-aksi"
                    >
                        {{ __('admin.view_details') }}
                    </a>

                </div>

            </div>

        @empty

            <div class="report-card text-center py-5">

                <h3 class="h5 fw-bold">
                    {{ __('admin.no_reports_found') }}
                </h3>

                <p class="text-muted mb-0">
                    {{ __('admin.no_reports_description') }}
                </p>

            </div>

        @endforelse

        <div class="mt-4">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
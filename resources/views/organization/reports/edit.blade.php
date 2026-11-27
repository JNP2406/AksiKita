@extends('layouts.app')

@section('title', __('organization.edit_report_title'))

@push('styles')
<style>
    .report-edit-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .report-edit-heading {
        font-size: clamp(1.9rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .report-edit-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        padding: 32px;
        margin-bottom: 24px;
    }

    .report-edit-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    .report-status {
        display: inline-block;
        border-radius: 30px;
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .report-status-draft {
        background: #fff1d6;
        color: #8a5900;
    }

    .report-status-published {
        background: #e2f6e9;
        color: #176b3d;
    }

    @media(max-width: 576px) {
        .report-edit-card {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')

@php
    $organization = auth()->user()->organizationProfile;
    $activity = $report->activity;

    $isSuspended = (bool) $organization->is_suspended;

    $canPublish = !$isSuspended
        && $organization->verification_status === 'approved'
        && $activity->status === 'completed'
        && $report->status === 'draft';

    $activityStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
        'completed' => __('organization.status_completed'),
        'cancelled' => __('organization.status_cancelled'),
    ];

    $reportStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
    ];
@endphp

<section class="report-edit-header">
    <div class="container">

        <a
            href="{{ route('organization.dashboard') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('organization.back_to_dashboard') }}</span>
        </a>

        <p class="text-aksi fw-bold mt-2 mb-2">
            {{ __('organization.activity_documentation_label') }}
        </p>

        <h1 class="report-edit-heading mb-3">
            {{ __('organization.edit_report_title') }}
        </h1>

        <h2 class="h5 fw-bold mb-3">
            {{ $report->title }}
        </h2>

        <div class="d-flex align-items-center flex-wrap gap-2">

            <span class="report-status report-status-{{ $report->status }}">
                {{ __('organization.report_status_label') }}:
                {{ $reportStatusLabels[$report->status]
                    ?? ucfirst($report->status) }}
            </span>

            <span class="badge bg-light border text-dark px-3 py-2">
                {{ __('organization.activity_status') }}:
                {{ $activityStatusLabels[$activity->status]
                    ?? ucfirst($activity->status) }}
            </span>

        </div>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                @if($errors->any())

                    <div class="alert alert-danger rounded-4 mb-4">

                        <strong>
                            {{ __('organization.check_report_errors') }}
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                @if($isSuspended)

                    <div class="alert alert-danger rounded-4 mb-4">
                        {{ __('organization.edit_report_suspended_notice') }}
                    </div>

                @else

                    <div class="report-edit-card">

                        <h2 class="h5 fw-bold mb-2">
                            {{ __('organization.report_information') }}
                        </h2>

                        <p class="text-muted small mb-4">
                            {{ __('organization.related_activity') }}:
                            <strong>{{ $activity->title }}</strong>
                        </p>

                        <form
                            action="{{ route('organization.reports.update', $report) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            @method('PUT')

                            @include('organization.reports._form', [
                                'report' => $report
                            ])

                            <hr class="my-4">

                            <div class="d-flex justify-content-end flex-wrap gap-3">

                                <a
                                    href="{{ route('organization.dashboard') }}"
                                    class="btn btn-light border px-4"
                                >
                                    {{ __('organization.cancel') }}
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-aksi px-4"
                                >
                                    {{ __('organization.save_changes') }}
                                </button>

                            </div>

                        </form>

                    </div>

                    <div class="report-edit-card">

                        <h2 class="h5 fw-bold mb-3">
                            {{ __('organization.publication') }}
                        </h2>

                        @if($report->status === 'published')

                            <div class="alert alert-success mb-0">

                                {{ __('organization.report_already_published') }}

                                @if($report->published_at)

                                    <div class="mt-2 small">
                                        {{ __('organization.published_on') }}:
                                        {{ $report->published_at->format('d M Y, H:i') }}
                                    </div>

                                @endif

                            </div>

                        @elseif($canPublish)

                            <p class="text-muted mb-3">
                                {{ __('organization.report_ready_to_publish') }}
                            </p>

                            <form
                                action="{{ route('organization.reports.publish', $report) }}"
                                method="POST"
                                data-confirm-message="{{ __('organization.confirm_publish_report') }}"
                                onsubmit="return confirm(this.dataset.confirmMessage)"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn btn-success px-4"
                                >
                                    {{ __('organization.publish_report') }}
                                </button>

                            </form>

                        @else

                            <div class="alert alert-warning mb-0">
                                {{ __('organization.report_cannot_publish') }}
                            </div>

                        @endif

                    </div>

                    <div class="report-edit-card border-danger-subtle">

                        <h2 class="h5 fw-bold text-danger mb-3">
                            {{ __('organization.danger_zone') }}
                        </h2>

                        <p class="text-muted small mb-3">
                            {{ __('organization.delete_report_warning') }}
                        </p>

                        <form
                            action="{{ route('organization.reports.destroy', $report) }}"
                            method="POST"
                            data-confirm-message="{{ __('organization.confirm_delete_report') }}"
                            onsubmit="return confirm(this.dataset.confirmMessage)"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-outline-danger"
                            >
                                {{ __('organization.delete_report') }}
                            </button>

                        </form>

                    </div>

                @endif

            </div>
        </div>
    </div>
</section>

@endsection
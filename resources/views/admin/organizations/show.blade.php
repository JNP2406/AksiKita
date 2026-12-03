@extends('layouts.app')

@section('title', __('admin.organization_details_title'))

@push('styles')
<style>
    .detail-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 45px 0;
    }

    .detail-title {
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

    .verification-badge {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 8px 14px;
        border-radius: 50px;
    }

    .badge-approved {
        background: #e2f6e9;
        color: #176b3d;
    }

    .badge-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .badge-rejected,
    .badge-suspended {
        background: #ffe5e5;
        color: #af2929;
    }

    .section-title {
        font-size: 1.35rem;
        font-weight: 800;
    }

    .danger-section {
        border-color: #f2cccc;
    }
</style>
@endpush

@section('content')

@php
    $isSuspended = (bool) $organization->is_suspended;

    $statusLabels = [
        'pending' => __('admin.verification_pending_label'),
        'approved' => __('admin.verification_approved_label'),
        'rejected' => __('admin.verification_rejected_label'),
    ];

    $statusClasses = [
        'pending' => 'badge-pending',
        'approved' => 'badge-approved',
        'rejected' => 'badge-rejected',
    ];

    $fromReportId = request()->integer('from_report');

    $backUrl = $fromReportId > 0
        ? route('admin.reports.show', $fromReportId)
        : route('admin.organizations.index');

    $backLabel = $fromReportId > 0
        ? __('admin.back_to_reports')
        : __('admin.back_to_organizations');
@endphp

<section class="detail-header">
    <div class="container">

        <a
            href="{{ $backUrl }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ $backLabel }}</span>
        </a>

        <h1 class="detail-title mt-2 mb-3">
            {{ $organization->organization_name }}
        </h1>

        <div class="d-flex flex-wrap gap-2">

            <span class="verification-badge {{
                $statusClasses[$organization->verification_status]
                    ?? 'badge-pending'
            }}">
                {{ $statusLabels[$organization->verification_status]
                    ?? __('admin.status_unknown') }}
            </span>

            @if($isSuspended)
                <span class="verification-badge badge-suspended">
                    {{ __('admin.status_suspended') }}
                </span>
            @endif

        </div>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-7">

                <div class="detail-card">

                    <h2 class="section-title mb-4">
                        {{ __('admin.organization_information') }}
                    </h2>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <p class="detail-label">
                                {{ __('admin.organization_name') }}
                            </p>

                            <p class="detail-value">
                                {{ $organization->organization_name }}
                            </p>

                        </div>

                        <div class="col-md-6">

                            <p class="detail-label">
                                {{ __('admin.account_name') }}
                            </p>

                            <p class="detail-value">
                                {{ $organization->user->name }}
                            </p>

                        </div>

                        <div class="col-md-6">

                            <p class="detail-label">
                                {{ __('admin.email_address') }}
                            </p>

                            <p class="detail-value">
                                {{ $organization->user->email }}
                            </p>

                        </div>

                        <div class="col-md-6">

                            <p class="detail-label">
                                {{ __('admin.contact_number') }}
                            </p>

                            <p class="detail-value">
                                {{ $organization->contact_phone
                                    ?: __('admin.not_provided') }}
                            </p>

                        </div>

                        <div class="col-12">

                            <p class="detail-label">
                                {{ __('admin.address') }}
                            </p>

                            <p class="detail-value">
                                {{ $organization->address
                                    ?: __('admin.not_provided') }}
                            </p>

                        </div>

                        <div class="col-12">

                            <p class="detail-label">
                                {{ __('admin.description') }}
                            </p>

                            <p class="text-muted mb-0">
                                {{ $organization->description
                                    ?: __('admin.not_provided') }}
                            </p>

                        </div>

                    </div>
                </div>

                <div class="detail-card">

                    <h2 class="section-title mb-4">
                        {{ __('admin.verification_document') }}
                    </h2>

                    <div class="mb-3">

                        <p class="detail-label">
                            {{ __('admin.document_type') }}
                        </p>

                        <p class="detail-value">
                            {{ strtoupper($organization->document_type) }}
                        </p>

                    </div>

                    <div class="mb-4">

                        <p class="detail-label">
                            {{ __('admin.document_number') }}
                        </p>

                        <p class="detail-value">
                            {{ $organization->document_number }}
                        </p>

                    </div>

                    <a
                        href="{{ route('admin.organizations.document', $organization) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline-aksi"
                    >
                        {{ __('admin.view_verification_document') }}
                    </a>

                    <p class="text-muted small mt-3 mb-0">
                        {{ __('admin.private_document_note') }}
                    </p>

                </div>

                <div class="detail-card">

                    <h2 class="section-title mb-3">
                        {{ __('admin.verification_management') }}
                    </h2>

                    @if($organization->verification_status === 'pending')

                        <p class="text-muted mb-4">
                            {{ __('admin.verification_review_instruction') }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <form
                                action="{{ route('admin.organizations.approve', $organization) }}"
                                method="POST"
                                data-confirm-message="{{ __('admin.confirm_approve_organization') }}"
                                onsubmit="return confirm(this.dataset.confirmMessage)"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >
                                    {{ __('admin.approve_organization') }}
                                </button>

                            </form>

                            <button
                                type="button"
                                class="btn btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#rejectModal"
                            >
                                {{ __('admin.reject_organization') }}
                            </button>

                        </div>

                    @elseif($organization->verification_status === 'approved')

                        <p class="mb-2">
                            <span class="verification-badge badge-approved">
                                {{ __('admin.organization_verified') }}
                            </span>
                        </p>

                        <p class="text-muted small mb-0">
                            {{ __('admin.verified_at') }}:
                            {{ $organization->verified_at
                                ? $organization->verified_at->format('d M Y H:i')
                                : __('admin.not_available') }}
                        </p>

                    @else

                        <span class="verification-badge badge-rejected">
                            {{ __('admin.verification_rejected') }}
                        </span>

                        <p class="detail-label mt-3">
                            {{ __('admin.rejection_reason') }}
                        </p>

                        <p class="text-muted mb-0">
                            {{ $organization->rejection_reason
                                ?: __('admin.not_provided') }}
                        </p>

                    @endif

                </div>

            </div>

            <div class="col-lg-5">

                <div class="detail-card">

                    <h2 class="section-title mb-3">
                        {{ __('admin.suspension_management') }}
                    </h2>

                    @if($isSuspended)

                        <span class="verification-badge badge-suspended mb-3">
                            {{ __('admin.currently_suspended') }}
                        </span>

                        <p class="detail-label">
                            {{ __('admin.suspension_reason') }}
                        </p>

                        <p class="text-muted">
                            {{ $organization->suspension_reason
                                ?: __('admin.not_provided') }}
                        </p>

                        <form
                            action="{{ route('admin.organizations.unsuspend', $organization) }}"
                            method="POST"
                            data-confirm-message="{{ __('admin.confirm_unsuspend_organization') }}"
                            onsubmit="return confirm(this.dataset.confirmMessage)"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn btn-success w-100"
                            >
                                {{ __('admin.unsuspend_organization') }}
                            </button>

                        </form>

                    @elseif($organization->verification_status === 'approved')

                        <p class="text-muted">
                            {{ __('admin.organization_active_notice') }}
                        </p>

                        <button
                            type="button"
                            class="btn btn-outline-danger w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#suspendModal"
                        >
                            {{ __('admin.suspend_organization') }}
                        </button>

                    @else

                        <p class="text-muted mb-0">
                            {{ __('admin.suspension_unavailable_notice') }}
                        </p>

                    @endif

                </div>

                <div class="detail-card danger-section">

                    <h2 class="section-title text-danger mb-3">
                        {{ __('admin.danger_zone') }}
                    </h2>

                    <p class="text-muted small">
                        {{ __('admin.delete_organization_warning') }}
                    </p>

                    <button
                        type="button"
                        class="btn btn-danger w-100"
                        disabled
                    >
                        {{ __('admin.delete_permanently') }}
                    </button>

                    <p class="text-muted small mt-3 mb-0">
                        {{ __('admin.delete_disabled_notice') }}
                    </p>

                </div>

            </div>

        </div>
    </div>
</section>

@if($organization->verification_status === 'pending')

    <div
        class="modal fade"
        id="rejectModal"
        tabindex="-1"
        aria-labelledby="rejectModalTitle"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form
                    action="{{ route('admin.organizations.reject', $organization) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <div class="modal-header">

                        <h2
                            class="modal-title h5 fw-bold"
                            id="rejectModalTitle"
                        >
                            {{ __('admin.reject_organization') }}
                        </h2>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="{{ __('admin.close') }}"
                        ></button>

                    </div>

                    <div class="modal-body">

                        <p class="text-muted">
                            {{ __('admin.reject_modal_description') }}
                        </p>

                        <label
                            for="rejection-reason"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.rejection_reason') }}
                        </label>

                        <textarea
                            id="rejection-reason"
                            name="rejection_reason"
                            class="form-control"
                            rows="4"
                            maxlength="2000"
                            required
                        >{{ old('rejection_reason') }}</textarea>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            {{ __('admin.cancel') }}
                        </button>

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            {{ __('admin.confirm_rejection') }}
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

@endif

@if($organization->verification_status === 'approved' && !$isSuspended)

    <div
        class="modal fade"
        id="suspendModal"
        tabindex="-1"
        aria-labelledby="suspendModalTitle"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form
                    action="{{ route('admin.organizations.suspend', $organization) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <div class="modal-header">

                        <h2
                            class="modal-title h5 fw-bold"
                            id="suspendModalTitle"
                        >
                            {{ __('admin.suspend_organization') }}
                        </h2>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="{{ __('admin.close') }}"
                        ></button>

                    </div>

                    <div class="modal-body">

                        <p class="text-muted">
                            {{ __('admin.suspend_modal_description') }}
                        </p>

                        <label
                            for="suspension-reason"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.suspension_reason') }}
                        </label>

                        <textarea
                            id="suspension-reason"
                            name="suspension_reason"
                            class="form-control"
                            rows="4"
                            maxlength="2000"
                            required
                        >{{ old('suspension_reason') }}</textarea>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            {{ __('admin.cancel') }}
                        </button>

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            {{ __('admin.confirm_suspension') }}
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>

@endif

@endsection 
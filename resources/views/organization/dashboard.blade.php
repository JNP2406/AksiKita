@extends('layouts.app')

@section('title', __('organization.dashboard_title'))

@push('styles')
<style>
    .org-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .org-heading {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
    }

    .org-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 26px;
        height: 100%;
    }

    .org-logo {
        width: 76px;
        height: 76px;
        border-radius: 15px;
        object-fit: cover;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .org-stat-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #c62828;
    }

    .org-rating-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #c62828;
    }

    .org-rating-stars {
        color: #e6a100;
        font-size: 1.25rem;
        letter-spacing: 2px;
    }

    .org-label {
        color: #888888;
        font-size: 0.85rem;
        margin-bottom: 4px;
    }

    .org-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .org-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .org-status-approved {
        background: #e2f6e9;
        color: #176b3d;
    }

    .org-status-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .org-status-rejected,
    .org-status-suspended {
        background: #ffe5e5;
        color: #af2929;
    }

    .activity-row {
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 22px;
        background: #ffffff;
        margin-bottom: 16px;
    }

    .activity-row-title {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .section-title {
        font-size: 1.6rem;
        font-weight: 800;
    }
</style>
@endpush

@section('content')

@php
    $isSuspended = (bool) $organizationProfile->is_suspended;

    $isVerified = $organizationProfile->verification_status === 'approved';

    $canManage = $isVerified && !$isSuspended;

    $organizationProfile->loadAvg('reviews', 'rating');
    $organizationProfile->loadCount('reviews');

    $averageRating = (float) ($organizationProfile->reviews_avg_rating ?? 0);
    $reviewCount = (int) ($organizationProfile->reviews_count ?? 0);
    $roundedRating = (int) round($averageRating);

    $verificationLabels = [
        'pending' => __('organization.verification_pending'),
        'approved' => __('organization.verification_approved'),
        'rejected' => __('organization.verification_rejected'),
    ];

    $activityStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
        'completed' => __('organization.status_completed'),
        'cancelled' => __('organization.status_cancelled'),
    ];
@endphp

<section class="org-header">
    <div class="container">

        <p class="text-aksi fw-bold mb-2">
            {{ __('organization.dashboard_label') }}
        </p>

        <h1 class="org-heading mb-3">
            {{ __('organization.welcome', [
                'name' => $organizationProfile->organization_name
            ]) }}
        </h1>

        <p class="text-muted mb-4">
            {{ __('organization.dashboard_description') }}
        </p>

        <div class="d-flex align-items-center flex-wrap gap-2">

            <span class="org-status org-status-{{ $organizationProfile->verification_status }}">
                {{ $verificationLabels[$organizationProfile->verification_status]
                    ?? __('organization.unknown') }}
            </span>

            @if($isSuspended)
                <span class="org-status org-status-suspended">
                    {{ __('organization.suspended') }}
                </span>
            @else
                <span class="org-status org-status-approved">
                    {{ __('organization.active') }}
                </span>
            @endif

        </div>

    </div>
</section>

<section class="py-5">
    <div class="container">

        @if($isSuspended)

            <div class="alert alert-danger rounded-4 mb-4">

                <h2 class="h6 fw-bold">
                    {{ __('organization.organization_suspended') }}
                </h2>

                <p class="mb-1">
                    {{ __('organization.suspended_description') }}
                </p>

                @if($organizationProfile->suspension_reason)
                    <p class="mb-0">
                        <strong>
                            {{ __('organization.reason') }}:
                        </strong>
                        {{ $organizationProfile->suspension_reason }}
                    </p>
                @endif

            </div>

        @elseif($organizationProfile->verification_status === 'pending')

            <div class="alert alert-warning rounded-4 mb-4">

                <strong>
                    {{ __('organization.waiting_verification') }}
                </strong>

                {{ __('organization.waiting_description') }}

            </div>

        @elseif($organizationProfile->verification_status === 'rejected')

            <div class="alert alert-danger rounded-4 mb-4">

                <strong>
                    {{ __('organization.verification_rejected_heading') }}
                </strong>

                @if($organizationProfile->rejection_reason)
                    {{ $organizationProfile->rejection_reason }}
                @else
                    {{ __('organization.contact_admin') }}
                @endif

            </div>

        @endif

        <div class="row g-4 mb-4">

            <div class="col-md-6">
                <div class="org-card">

                    <p class="text-muted fw-semibold mb-2">
                        {{ __('organization.total_activities') }}
                    </p>

                    <div class="org-stat-value">
                        {{ $totalActivities }}
                    </div>

                    <p class="text-muted small mb-0">
                        {{ __('organization.total_activities_description') }}
                    </p>

                </div>
            </div>

            <div class="col-md-6">
                <div class="org-card">

                    <p class="text-muted fw-semibold mb-2">
                        {{ __('organization.approved_completed_applications') }}
                    </p>

                    <div class="org-stat-value">
                        {{ $totalVolunteers }}
                    </div>

                    <p class="text-muted small mb-0">
                        {{ __('organization.approved_completed_description') }}
                    </p>

                </div>
            </div>

        </div>

        <div class="org-card mb-4" style="height: auto;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">

                <div>

                    <h2 class="h5 fw-bold mb-3">
                        {{ __('organization.volunteer_reviews') }}
                    </h2>

                    <div class="d-flex align-items-center flex-wrap gap-3 mb-2">

                        <div class="org-rating-value">
                            {{ number_format($averageRating, 1) }}

                            <span class="fs-6 text-muted fw-normal">
                                / 5
                            </span>
                        </div>

                        <span
                            class="org-rating-stars"
                            aria-label="{{ __('organization.rating_stars', [
                                'rating' => $roundedRating
                            ]) }}"
                        >
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $roundedRating ? '★' : '☆' }}
                            @endfor
                        </span>

                    </div>

                    <p class="text-muted mb-0">
                        {{ $reviewCount }}

                        {{ $reviewCount === 1
                            ? __('organization.review_singular')
                            : __('organization.review_plural') }}
                    </p>

                </div>

                @if($canManage)

                    <div class="d-flex flex-wrap gap-2">

                        <a
                            href="{{ route('organizations.reviews', [
                                'organization' => $organizationProfile->id,
                                'from' => 'dashboard'
                            ]) }}"
                            class="btn btn-aksi"
                        >
                            {{ __('organization.view_all_reviews') }} &gt;
                        </a>

                    </div>

                @else

                    <p class="text-muted small mb-0">
                        {{ __('organization.reviews_unavailable') }}
                    </p>

                @endif

            </div>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="org-card">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        @if($organizationProfile->logo)

                            <img
                                src="{{ asset('storage/' . $organizationProfile->logo) }}"
                                class="org-logo"
                                alt="{{ __('organization.organization_logo') }}"
                            >

                        @else

                            <div class="org-logo">
                                {{ strtoupper(substr(
                                    $organizationProfile->organization_name,
                                    0,
                                    1
                                )) }}
                            </div>

                        @endif

                        <div>

                            <h2 class="h5 fw-bold mb-2">
                                {{ $organizationProfile->organization_name }}
                            </h2>

                            <span class="badge bg-danger-subtle text-danger">
                                {{ __('organization.organization') }}
                            </span>

                        </div>

                    </div>

                    <h3 class="h5 fw-bold mb-4">
                        {{ __('organization.organization_profile') }}
                    </h3>

                    <div class="mb-3">
                        <p class="org-label">
                            {{ __('organization.account_name') }}
                        </p>

                        <p class="org-value mb-0">
                            {{ $user->name }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="org-label">
                            {{ __('organization.email') }}
                        </p>

                        <p class="org-value mb-0">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="org-label">
                            {{ __('organization.contact_number') }}
                        </p>

                        <p class="org-value mb-0">
                            {{ $organizationProfile->contact_phone
                                ?: __('organization.not_provided') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="org-label">
                            {{ __('organization.address') }}
                        </p>

                        <p class="org-value mb-0">
                            {{ $organizationProfile->address
                                ?: __('organization.not_provided') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="org-label">
                            {{ __('organization.description') }}
                        </p>

                        <p class="text-muted mb-0">
                            {{ $organizationProfile->description
                                ?: __('organization.not_provided') }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <p class="org-label">
                            {{ __('organization.verification_document') }}
                        </p>

                        <p class="org-value mb-0">
                            {{ strtoupper($organizationProfile->document_type) }}
                            — {{ $organizationProfile->document_number }}
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn btn-outline-aksi w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#editOrganizationModal"
                        @disabled($isSuspended)
                    >
                        {{ __('organization.edit_profile') }}
                    </button>

                </div>

            </div>

            <div class="col-lg-8">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>
                        <h2 class="section-title mb-1">
                            {{ __('organization.my_activities') }}
                        </h2>

                        <p class="text-muted mb-0">
                            {{ __('organization.my_activities_description') }}
                        </p>
                    </div>

                    @if(!$isSuspended)

                        <a
                            href="{{ route('organization.activities.create') }}"
                            class="btn btn-aksi px-4"
                        >
                            + {{ __('organization.create_activity') }}
                        </a>

                    @endif

                </div>

                @forelse($activities as $activity)

                    <div class="activity-row">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">

                            <div>

                                <h3 class="activity-row-title mb-2">
                                    {{ $activity->title }}
                                </h3>

                                <p class="text-muted small mb-0">
                                    {{ $activity->category }}
                                </p>

                            </div>

                            <span class="badge {{
                                match($activity->status) {
                                    'published' => 'text-bg-success',
                                    'completed' => 'text-bg-primary',
                                    'cancelled' => 'text-bg-danger',
                                    default => 'text-bg-secondary',
                                }
                            }} px-3 py-2">
                                {{ $activityStatusLabels[$activity->status]
                                    ?? ucfirst($activity->status) }}
                            </span>

                        </div>

                        <div class="row g-3 mb-3">

                            <div class="col-sm-6">

                                <p class="org-label">
                                    {{ __('organization.activity_date') }}
                                </p>

                                <p class="org-value mb-0">
                                    {{ $activity->activity_date->format('d M Y') }}
                                </p>

                            </div>

                            <div class="col-sm-6">

                                <p class="org-label">
                                    {{ __('organization.applications') }}
                                </p>

                                <p class="org-value mb-0">
                                    {{ $activity->approved_applications_count }}
                                    / {{ $activity->quota }}
                                    {{ __('organization.quota') }}
                                </p>

                            </div>

                            <div class="col-12">

                                <p class="org-label">
                                    {{ __('organization.location') }}
                                </p>

                                <p class="org-value mb-0">
                                    {{ $activity->location }}
                                </p>

                            </div>

                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            @if(!$isSuspended)

                                <a
                                    href="{{ route('organization.activities.edit', $activity) }}"
                                    class="btn btn-outline-aksi btn-sm"
                                >
                                    {{ __('organization.edit_activity') }}
                                </a>

                                <a
                                    href="{{ route('organization.applications.index', $activity) }}"
                                    class="btn btn-outline-aksi btn-sm"
                                >
                                    {{ __('organization.manage_applications') }}
                                </a>

                            @endif

                            @if($canManage && $activity->status === 'draft')

                                <form
                                    action="{{ route('organization.activities.publish', $activity) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn btn-aksi btn-sm"
                                    >
                                        {{ __('organization.publish') }}
                                    </button>

                                </form>

                            @endif

                            @if(
                                $canManage
                                && $activity->status === 'published'
                                && $activity->activity_date->isBefore(today())
                            )

                                <form
                                    action="{{ route('organization.activities.complete', $activity) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn btn-aksi btn-sm"
                                    >
                                        {{ __('organization.mark_completed') }}
                                    </button>

                                </form>

                            @endif

                            @if($canManage && $activity->status === 'completed')

                                <a
                                    href="{{ route('organization.reports.create', $activity) }}"
                                    class="btn btn-outline-aksi btn-sm"
                                >
                                    {{ __('organization.create_activity_report') }}
                                </a>

                            @endif

                        </div>

                        @if($activity->reports->isNotEmpty())

                            <div class="border-top mt-4 pt-3">

                                <h4 class="h6 fw-bold mb-3">
                                    {{ __('organization.activity_reports_count', [
                                        'count' => $activity->reports->count()
                                    ]) }}
                                </h4>

                                @foreach($activity->reports->sortByDesc('created_at') as $report)

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 rounded-3 bg-light p-3 mb-2">

                                        <div>

                                            <p class="fw-semibold mb-1">
                                                {{ $report->title }}
                                            </p>

                                            <span class="badge {{ $report->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                {{ $activityStatusLabels[$report->status]
                                                    ?? ucfirst($report->status) }}
                                            </span>

                                        </div>

                                        <div class="d-flex flex-wrap gap-2">

                                            <button
                                                type="button"
                                                class="btn btn-outline-aksi btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewReportModal{{ $report->id }}"
                                            >
                                                {{ __('organization.view_report') }}
                                            </button>

                                            @if(!$isSuspended)

                                                <a
                                                    href="{{ route('organization.reports.edit', $report) }}"
                                                    class="btn btn-aksi btn-sm"
                                                >
                                                    {{ __('organization.edit_report') }}
                                                </a>

                                            @endif

                                        </div>

                                    </div>

                                    <div
                                        class="modal fade"
                                        id="viewReportModal{{ $report->id }}"
                                        tabindex="-1"
                                        aria-labelledby="viewReportTitle{{ $report->id }}"
                                        aria-hidden="true"
                                    >

                                        <div class="modal-dialog modal-lg modal-dialog-scrollable">

                                            <div class="modal-content border-0 rounded-4">

                                                <div class="modal-header">

                                                    <h2
                                                        class="modal-title h5 fw-bold"
                                                        id="viewReportTitle{{ $report->id }}"
                                                    >
                                                        {{ $report->title }}
                                                    </h2>

                                                    <button
                                                        type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="{{ __('organization.close') }}"
                                                    ></button>

                                                </div>

                                                <div class="modal-body p-4">

                                                    <span class="badge {{ $report->status === 'published' ? 'text-bg-success' : 'text-bg-secondary' }} mb-3">
                                                        {{ $activityStatusLabels[$report->status]
                                                            ?? ucfirst($report->status) }}
                                                    </span>

                                                    <p class="text-muted small mb-3">
                                                        {{ __('organization.activity') }}:
                                                        {{ $activity->title }}
                                                    </p>

                                                    @if($report->documentation_photo)

                                                        <img
                                                            src="{{ asset('storage/' . $report->documentation_photo) }}"
                                                            alt="{{ __('organization.documentation_alt', ['title' => $report->title]) }}"
                                                            class="img-fluid rounded-3 w-100 mb-4"
                                                            style="max-height: 380px; object-fit: cover;"
                                                            loading="lazy"
                                                        >

                                                    @endif

                                                    <h3 class="h6 fw-bold">
                                                        {{ __('organization.report_content') }}
                                                    </h3>

                                                    <p style="white-space: pre-line; overflow-wrap: anywhere;">{{ $report->content }}</p>

                                                    @if($report->outcomes)

                                                        <hr>

                                                        <h3 class="h6 fw-bold">
                                                            {{ __('organization.activity_outcomes') }}
                                                        </h3>

                                                        <p style="white-space: pre-line; overflow-wrap: anywhere;">{{ $report->outcomes }}</p>

                                                    @endif

                                                    @if($report->status === 'published' && $report->published_at)

                                                        <p class="text-muted small mt-3 mb-0">
                                                            {{ __('organization.published_on') }}:
                                                            {{ $report->published_at->format('d M Y, H:i') }}
                                                        </p>

                                                    @endif

                                                </div>

                                                <div class="modal-footer">

                                                    <button
                                                        type="button"
                                                        class="btn btn-light border"
                                                        data-bs-dismiss="modal"
                                                    >
                                                        {{ __('organization.close') }}
                                                    </button>

                                                    @if(!$isSuspended)

                                                        <a
                                                            href="{{ route('organization.reports.edit', $report) }}"
                                                            class="btn btn-aksi"
                                                        >
                                                            {{ __('organization.edit_report') }}
                                                        </a>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                    </div>

                @empty

                    <div class="org-card text-center py-5">

                        <h3 class="h5 fw-bold">
                            {{ __('organization.no_activities') }}
                        </h3>

                        <p class="text-muted">
                            {{ __('organization.no_activities_description') }}
                        </p>

                        @if(!$isSuspended)

                            <a
                                href="{{ route('organization.activities.create') }}"
                                class="btn btn-aksi"
                            >
                                {{ __('organization.create_first_activity') }}
                            </a>

                        @endif

                    </div>

                @endforelse

                <div class="mt-4">
                    {{ $activities->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>
</section>

<div
    class="modal fade"
    id="editOrganizationModal"
    tabindex="-1"
    aria-labelledby="editOrganizationTitle"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">

                <h2
                    class="modal-title h5 fw-bold"
                    id="editOrganizationTitle"
                >
                    {{ __('organization.edit_organization_profile') }}
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="{{ __('organization.close') }}"
                ></button>

            </div>

            <form
                action="{{ route('organization.profile.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="modal-body p-4">

                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="org-account-name"
                        >
                            {{ __('organization.account_name') }}
                        </label>

                        <input
                            id="org-account-name"
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            maxlength="255"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="org-name"
                        >
                            {{ __('organization.organization_name') }}
                        </label>

                        <input
                            id="org-name"
                            type="text"
                            name="organization_name"
                            class="form-control"
                            value="{{ old('organization_name', $organizationProfile->organization_name) }}"
                            maxlength="255"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="org-description"
                        >
                            {{ __('organization.description') }}
                        </label>

                        <textarea
                            id="org-description"
                            name="description"
                            rows="4"
                            maxlength="5000"
                            class="form-control"
                        >{{ old('description', $organizationProfile->description) }}</textarea>

                    </div>

                    <div class="row g-3 mb-3">

                        <div class="col-md-6">

                            <label
                                class="form-label"
                                for="org-phone"
                            >
                                {{ __('organization.contact_phone') }}
                            </label>

                            <input
                                id="org-phone"
                                type="text"
                                name="contact_phone"
                                class="form-control"
                                value="{{ old('contact_phone', $organizationProfile->contact_phone) }}"
                                maxlength="30"
                            >

                        </div>

                        <div class="col-md-6">

                            <label
                                class="form-label"
                                for="org-logo"
                            >
                                {{ __('organization.organization_logo') }}
                            </label>

                            <input
                                id="org-logo"
                                type="file"
                                name="logo"
                                class="form-control"
                                accept="image/png,image/jpeg,image/webp"
                            >

                        </div>

                    </div>

                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="org-address"
                        >
                            {{ __('organization.address') }}
                        </label>

                        <input
                            id="org-address"
                            type="text"
                            name="address"
                            class="form-control"
                            value="{{ old('address', $organizationProfile->address) }}"
                            maxlength="255"
                        >

                    </div>

                    <p class="text-muted small mb-0">
                        {{ __('organization.verification_note') }}
                    </p>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        {{ __('organization.cancel') }}
                    </button>

                    <button
                        type="submit"
                        class="btn btn-aksi"
                        @disabled($isSuspended)
                    >
                        {{ __('organization.save_changes') }}
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
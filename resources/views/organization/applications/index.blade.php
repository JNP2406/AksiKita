@extends('layouts.app')

@section('title', __('organization.manage_applications_title'))

@push('styles')
<style>
    .applications-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .applications-heading {
        font-size: clamp(1.9rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .applications-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 26px;
        margin-bottom: 20px;
    }

    .application-name {
        font-size: 1.15rem;
        font-weight: 800;
    }

    .application-label {
        color: #888888;
        font-size: 0.85rem;
        margin-bottom: 5px;
    }

    .application-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .application-status {
        display: inline-block;
        padding: 7px 14px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .status-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .status-approved {
        background: #e4f1ff;
        color: #145e92;
    }

    .status-rejected,
    .status-absent {
        background: #ffe5e5;
        color: #af2929;
    }

    .status-completed {
        background: #e2f6e9;
        color: #176b3d;
    }

    .summary-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
    }

    .summary-value {
        color: #c62828;
        font-size: 2rem;
        font-weight: 800;
    }

    .application-message {
        white-space: pre-line;
        overflow-wrap: anywhere;
        color: #666666;
        line-height: 1.6;
        margin-top: 0;
        margin-bottom: 0;
    }

    .application-answer-group {
        margin-bottom: 2px;
    }

    .application-answer-group .application-label {
        margin-bottom: 4px;
    }

    .task-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
    }

    .applications-card .form-control:focus,
    .applications-card .form-select:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }
</style>
@endpush

@section('content')

@php
    $organization = auth()->user()->organizationProfile;

    $isSuspended = (bool) $organization->is_suspended;

    $statusLabels = [
        'pending' => __('organization.status_pending'),
        'approved' => __('organization.status_approved'),
        'rejected' => __('organization.status_rejected'),
        'completed' => __('organization.status_completed'),
        'absent' => __('organization.status_absent'),
    ];

    $activityStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
        'completed' => __('organization.status_completed'),
        'cancelled' => __('organization.status_cancelled'),
    ];

    $volunteerStatusLabels = [
        'student' => __('organization.student'),
        'employed' => __('organization.employed'),
        'other' => __('organization.other'),
    ];
@endphp

<section class="applications-header">
    <div class="container">

        <a
            href="{{ route('organization.dashboard') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('organization.back_to_dashboard') }}</span>
        </a>

        <p class="text-aksi fw-bold mt-2 mb-2">
            {{ __('organization.management_label') }}
        </p>

        <h1 class="applications-heading mb-3">
            {{ __('organization.manage_applications_title') }}
        </h1>

        <h2 class="h5 fw-bold mb-2">
            {{ $activity->title }}
        </h2>

        <p class="text-muted mb-3">
            {{ $activity->activity_date->format('d M Y') }}
            · {{ $activity->location }}
        </p>

        <span class="badge bg-danger-subtle text-danger px-3 py-2">
            {{ __('organization.activity_status') }}:
            {{ $activityStatusLabels[$activity->status]
                ?? ucfirst($activity->status) }}
        </span>

    </div>
</section>

<section class="py-5">
    <div class="container">

        @if($isSuspended)
            <div class="alert alert-danger rounded-4 mb-4">
                {{ __('organization.organization_suspended_notice') }}
            </div>
        @endif

        @if($activity->status === 'completed')
            <div class="alert alert-info rounded-4 mb-4">
                {{ __('organization.activity_completed_notice') }}
            </div>
        @endif

        <div class="row g-3 mb-5">
            @foreach($statusLabels as $status => $label)
                <div class="col-6 col-md-4 col-xl">
                    <div class="summary-card">

                        <p class="text-muted fw-semibold small mb-2">
                            {{ $label }}
                        </p>

                        <div class="summary-value">
                            {{ $statusCounts[$status] ?? 0 }}
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h2 class="h4 fw-bold mb-2">
                    {{ __('organization.volunteer_applications') }}
                </h2>

                <p class="text-muted mb-0">
                    {{ __('organization.applications_description') }}
                </p>
            </div>

            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                {{ __('organization.application_count', [
                    'count' => $applications->total()
                ]) }}
            </span>

        </div>

        @forelse($applications as $application)

            @php
                $volunteer = $application->volunteerProfile;
                $volunteerUser = $volunteer->user;
                $status = $application->status;
            @endphp

            <div class="applications-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                    <div>
                        <h3 class="application-name mb-2">
                            {{ $volunteerUser->name }}
                        </h3>

                        <p class="text-muted small mb-2">
                            {{ $volunteerUser->email }}
                        </p>

                        <a
                            href="{{ route('organization.volunteers.show', [
                                $volunteer,
                                'from_activity' => $activity->id
                            ]) }}"
                            class="text-aksi fw-semibold text-decoration-none small"
                        >
                            {{ __('organization.view_volunteer_profile') }}
                        </a>
                    </div>

                    <span class="application-status status-{{ $status }}">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>

                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <p class="application-label">
                            {{ __('organization.application_date') }}
                        </p>

                        <p class="application-value mb-0">
                            {{ $application->created_at->format('d M Y, H:i') }}
                        </p>

                    </div>

                    <div class="col-md-6">

                        <p class="application-label">
                            {{ __('organization.volunteer_status') }}
                        </p>

                        <p class="application-value mb-0">
                            {{ $volunteerStatusLabels[$volunteer->status]
                                ?? __('organization.not_provided') }}
                        </p>

                    </div>

                    <div class="col-12 application-answer-group">

                        <p class="application-label">
                            {{ __('organization.motivation') }}
                        </p>

                        <p class="application-message">{{ $application->motivation ?: __('organization.no_motivation') }}</p>

                    </div>

                    <div class="col-12 application-answer-group">

                        <p class="application-label">
                            {{ __('organization.requirement_answer') }}
                        </p>

                        <p class="application-message">{{ $application->requirement_answer ?: __('organization.no_answer') }}</p>

                    </div>

                </div>

                @if($status === 'pending')

                    @if(!$isSuspended && $activity->status === 'published')

                        <div class="border-top pt-4">

                            <h4 class="h6 fw-bold mb-3">
                                {{ __('organization.review_application') }}
                            </h4>

                            <div class="d-flex flex-wrap gap-2">

                                <form
                                    action="{{ route('organization.applications.approve', $application) }}"
                                    method="POST"
                                    data-confirm-message="{{ __('organization.confirm_approve') }}"
                                    onsubmit="return confirm(this.dataset.confirmMessage)"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn btn-success"
                                    >
                                        {{ __('organization.approve') }}
                                    </button>
                                </form>

                                <form
                                    action="{{ route('organization.applications.reject', $application) }}"
                                    method="POST"
                                    data-confirm-message="{{ __('organization.confirm_reject') }}"
                                    onsubmit="return confirm(this.dataset.confirmMessage)"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger"
                                    >
                                        {{ __('organization.reject') }}
                                    </button>
                                </form>

                            </div>

                        </div>

                    @else

                        <div class="alert alert-light border mb-0">
                            {{ __('organization.cannot_process') }}
                        </div>

                    @endif

                @endif

                @if($status === 'approved')

                    <div class="task-section mb-3">

                        <h4 class="h6 fw-bold mb-3">
                            {{ __('organization.assigned_task') }}
                        </h4>

                        @if($application->assigned_task)

                            <p class="application-message mb-3">{{ $application->assigned_task }}</p>

                        @else

                            <p class="text-muted small">
                                {{ __('organization.no_task') }}
                            </p>

                        @endif

                        @if(!$isSuspended)

                            <form
                                action="{{ route('organization.applications.task', $application) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <div class="mb-3">

                                    <label
                                        for="task-{{ $application->id }}"
                                        class="form-label fw-semibold"
                                    >
                                        {{ $application->assigned_task
                                            ? __('organization.update_task')
                                            : __('organization.assign_task') }}
                                    </label>

                                    <textarea
                                        id="task-{{ $application->id }}"
                                        name="assigned_task"
                                        class="form-control"
                                        rows="3"
                                        maxlength="1000"
                                        required
                                    >{{ $application->assigned_task }}</textarea>

                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-outline-aksi"
                                >
                                    {{ __('organization.save_task') }}
                                </button>

                            </form>

                        @endif

                    </div>

                    @if($activity->status === 'completed' && !$isSuspended)

                        <div class="border-top pt-4">

                            <h4 class="h6 fw-bold mb-3">
                                {{ __('organization.confirm_attendance') }}
                            </h4>

                            <p class="text-muted small mb-3">
                                {{ __('organization.attendance_description') }}
                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                <form
                                    action="{{ route('organization.applications.attendance', $application) }}"
                                    method="POST"
                                    data-confirm-message="{{ __('organization.confirm_present') }}"
                                    onsubmit="return confirm(this.dataset.confirmMessage)"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="attendance"
                                        value="present"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-success"
                                    >
                                        {{ __('organization.mark_present') }}
                                    </button>
                                </form>

                                <form
                                    action="{{ route('organization.applications.attendance', $application) }}"
                                    method="POST"
                                    data-confirm-message="{{ __('organization.confirm_absent') }}"
                                    onsubmit="return confirm(this.dataset.confirmMessage)"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="attendance"
                                        value="absent"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger"
                                    >
                                        {{ __('organization.mark_absent') }}
                                    </button>
                                </form>

                            </div>

                        </div>

                    @elseif($activity->status !== 'completed')

                        <p class="text-muted small mb-0">
                            {{ __('organization.attendance_unavailable') }}
                        </p>

                    @endif

                @endif

                @if($status === 'completed')

                    <div class="alert alert-success mb-0">
                        {{ __('organization.completed_application_notice') }}
                    </div>

                @endif

                @if($status === 'absent')

                    <div class="alert alert-warning mb-0">
                        {{ __('organization.absent_application_notice') }}
                    </div>

                @endif

                @if($status === 'rejected')

                    <div class="alert alert-light border mb-0">
                        {{ __('organization.rejected_application_notice') }}
                    </div>

                @endif

            </div>

        @empty

            <div class="applications-card text-center py-5">

                <h3 class="h5 fw-bold mb-3">
                    {{ __('organization.no_applications') }}
                </h3>

                <p class="text-muted mb-0">
                    {{ __('organization.no_applications_description') }}
                </p>

            </div>

        @endforelse

        <div class="mt-4">
            {{ $applications->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
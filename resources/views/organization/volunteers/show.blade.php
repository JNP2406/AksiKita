@extends('layouts.app')

@section('title', __('organization.volunteer_profile_title'))

@push('styles')
<style>
    .volunteer-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .volunteer-heading {
        font-size: clamp(1.8rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .volunteer-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .volunteer-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 800;
        object-fit: cover;
        flex-shrink: 0;
    }

    .profile-label {
        font-size: 0.85rem;
        color: #888888;
        margin-bottom: 5px;
    }

    .profile-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
    }

    .history-item {
        border: 1px solid #eeeeee;
        background: #ffffff;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .history-title {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .status-pill {
        display: inline-block;
        padding: 7px 13px;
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

    .history-meta {
        color: #777777;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')

@php
    $volunteerUser = $volunteerProfile->user;

    $statusLabels = [
        'pending' => __('organization.status_pending'),
        'approved' => __('organization.status_approved'),
        'rejected' => __('organization.status_rejected'),
        'completed' => __('organization.status_completed'),
        'absent' => __('organization.status_absent'),
    ];

    $volunteerStatus = match($volunteerProfile->status) {
        'student' => __('organization.student'),
        'employed' => __('organization.employed'),
        'other' => __('organization.other'),
        default => __('organization.not_provided'),
    };

    $fromActivityId = request()->integer('from_activity');

    $backToApplications = $fromActivityId > 0
        && \App\Models\Activity::query()
            ->whereKey($fromActivityId)
            ->whereHas('applications', function ($query) use ($volunteerProfile) {
                $query->where('volunteer_profile_id', $volunteerProfile->id);
            })
            ->whereHas('organizationProfile', function ($query) {
                $query->whereKey(auth()->user()->organizationProfile->id);
            })
            ->exists();

    $backUrl = $backToApplications
        ? route('organization.applications.index', $fromActivityId)
        : route('organization.dashboard');
@endphp

<section class="volunteer-header">
    <div class="container">

        <a
            href="{{ $backUrl }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>
                {{ $backToApplications
                    ? __('organization.back_to_manage_applications')
                    : __('organization.back_to_dashboard') }}
            </span>
        </a>

        <p class="text-aksi fw-bold mt-2 mb-2">
            {{ __('organization.volunteer_information_label') }}
        </p>

        <h1 class="volunteer-heading mb-3">
            {{ __('organization.volunteer_profile_title') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('organization.volunteer_profile_description') }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="volunteer-card">

                    <div class="text-center mb-4">

                        @if($volunteerProfile->profile_photo)

                            <img
                                src="{{ asset('storage/' . $volunteerProfile->profile_photo) }}"
                                alt="{{ $volunteerUser->name }}"
                                class="volunteer-avatar mx-auto mb-3"
                            >

                        @else

                            <div class="volunteer-avatar mx-auto mb-3">
                                {{ strtoupper(mb_substr($volunteerUser->name, 0, 1)) }}
                            </div>

                        @endif

                        <h2 class="h4 fw-bold mb-2">
                            {{ $volunteerUser->name }}
                        </h2>

                        <span class="badge bg-danger-subtle text-danger px-3 py-2">
                            {{ __('organization.volunteer_role') }}
                        </span>

                    </div>

                    <hr class="my-4">

                    <div class="mb-3">

                        <p class="profile-label">
                            {{ __('organization.full_name') }}
                        </p>

                        <p class="profile-value mb-0">
                            {{ $volunteerUser->name }}
                        </p>

                    </div>

                    <div class="mb-3">

                        <p class="profile-label">
                            {{ __('organization.email_address') }}
                        </p>

                        <p class="profile-value mb-0">
                            {{ $volunteerUser->email }}
                        </p>

                    </div>

                    <div class="mb-3">

                        <p class="profile-label">
                            {{ __('organization.date_of_birth') }}
                        </p>

                        <p class="profile-value mb-0">
                            {{ $volunteerProfile->date_of_birth
                                ? $volunteerProfile->date_of_birth->format('d M Y')
                                : __('organization.not_provided') }}
                        </p>

                    </div>

                    <div class="mb-3">

                        <p class="profile-label">
                            {{ __('organization.status_label') }}
                        </p>

                        <p class="profile-value mb-0">
                            {{ $volunteerStatus }}
                        </p>

                    </div>

                    <div class="mb-0">

                        <p class="profile-label">
                            {{ __('organization.institution_workplace') }}
                        </p>

                        <p class="profile-value mb-0">
                            {{ $volunteerProfile->institution ?: __('organization.not_provided') }}
                        </p>

                    </div>

                </div>

                <div class="alert alert-light border rounded-4">

                    <p class="fw-bold mb-2">
                        {{ __('organization.read_only_profile') }}
                    </p>

                    <p class="text-muted small mb-0">
                        {{ __('organization.read_only_description') }}
                    </p>

                </div>

            </div>

            <div class="col-lg-8">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>

                        <h2 class="section-title mb-2">
                            {{ __('organization.application_history') }}
                        </h2>

                        <p class="text-muted mb-0">
                            {{ __('organization.application_history_description') }}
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
                        $activity = $application->activity;
                    @endphp

                    <div class="history-item">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">

                            <div>

                                <h3 class="history-title mb-2">
                                    {{ $activity->title }}
                                </h3>

                                <p class="history-meta mb-0">
                                    {{ $activity->category }}
                                </p>

                            </div>

                            <span class="status-pill status-{{ $application->status }}">
                                {{ $statusLabels[$application->status]
                                    ?? ucfirst($application->status) }}
                            </span>

                        </div>

                        <div class="row g-3 mb-3">

                            <div class="col-sm-6">

                                <p class="profile-label">
                                    {{ __('organization.activity_date') }}
                                </p>

                                <p class="profile-value mb-0">
                                    {{ $activity->activity_date->format('d M Y') }}
                                </p>

                            </div>

                            <div class="col-sm-6">

                                <p class="profile-label">
                                    {{ __('organization.application_date') }}
                                </p>

                                <p class="profile-value mb-0">
                                    {{ $application->created_at->format('d M Y') }}
                                </p>

                            </div>

                            <div class="col-12">

                                <p class="profile-label">
                                    {{ __('organization.location') }}
                                </p>

                                <p class="profile-value mb-0">
                                    {{ $activity->location }}
                                </p>

                            </div>

                        </div>

                        @if($application->assigned_task)

                            <div class="bg-light rounded-3 p-3 mb-3">

                                <p class="fw-bold small mb-2">
                                    {{ __('organization.assigned_task') }}
                                </p>

                                <p class="text-muted small mb-0">
                                    {{ $application->assigned_task }}
                                </p>

                            </div>

                        @endif

                        <a
                            href="{{ route('organization.applications.index', $activity) }}"
                            class="btn btn-outline-aksi btn-sm"
                        >
                            {{ __('organization.view_activity_applications') }}
                        </a>

                    </div>

                @empty

                    <div class="volunteer-card text-center py-5">

                        <h3 class="h5 fw-bold mb-3">
                            {{ __('organization.no_application_history') }}
                        </h3>

                        <p class="text-muted mb-0">
                            {{ __('organization.no_application_history_description') }}
                        </p>

                    </div>

                @endforelse

                <div class="mt-4">
                    {{ $applications->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>
</section>

@endsection
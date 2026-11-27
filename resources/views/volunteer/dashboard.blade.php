@extends('layouts.app')

@section('title', __('volunteer.page_title'))

@push('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f2e4e4;
    }

    .dashboard-title {
        font-weight: 800;
        font-size: clamp(1.8rem, 4vw, 2.6rem);
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        height: 100%;
    }

    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        object-fit: cover;
    }

    .status-badge {
        display: inline-block;
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 50px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff4db;
        color: #8a5900;
    }

    .status-approved {
        background: #e4f4ff;
        color: #145e92;
    }

    .status-rejected,
    .status-absent {
        background: #ffebeb;
        color: #b42323;
    }

    .status-completed {
        background: #e4f7eb;
        color: #176b3d;
    }

    .application-item {
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 22px;
        background: #ffffff;
        margin-bottom: 16px;
    }

    .application-item h3 {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .info-label {
        font-size: 0.8rem;
        color: #888888;
        margin-bottom: 4px;
    }

    .info-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .dashboard-section-title {
        font-weight: 800;
        font-size: 1.6rem;
    }
</style>
@endpush

@section('content')

@php
    $statusLabels = [
        'pending' => __('volunteer.pending'),
        'approved' => __('volunteer.approved'),
        'rejected' => __('volunteer.rejected'),
        'absent' => __('volunteer.absent'),
        'completed' => __('volunteer.completed'),
    ];

    $profileStatusLabels = [
        'student' => __('volunteer.student'),
        'employed' => __('volunteer.employed'),
        'other' => __('volunteer.other'),
    ];
@endphp

<section class="dashboard-header">
    <div class="container">

        <span class="text-aksi fw-bold">
            {{ __('volunteer.dashboard_label') }}
        </span>

        <h1 class="dashboard-title mt-2 mb-3">
            {{ __('volunteer.welcome', ['name' => $user->name]) }}
        </h1>

        <p class="text-muted mb-4">
            {{ __('volunteer.dashboard_description') }}
        </p>

        <a
            href="{{ route('activities.index') }}"
            class="btn btn-aksi px-4 py-2"
        >
            {{ __('volunteer.explore_activities') }}
        </a>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="dashboard-card">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        @if($volunteerProfile->profile_photo)
                            <img
                                src="{{ asset('storage/' . $volunteerProfile->profile_photo) }}"
                                alt="{{ __('volunteer.profile_photo') }}"
                                class="profile-avatar"
                            >
                        @else
                            <div class="profile-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h2 class="h5 fw-bold mb-1">
                                {{ $user->name }}
                            </h2>

                            <span class="badge bg-danger-subtle text-danger">
                                {{ __('volunteer.volunteer') }}
                            </span>
                        </div>

                    </div>

                    <h3 class="h5 fw-bold mb-4">
                        {{ __('volunteer.my_profile') }}
                    </h3>

                    <div class="mb-3">
                        <p class="info-label">
                            {{ __('volunteer.email') }}
                        </p>

                        <p class="info-value mb-0">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="info-label">
                            {{ __('volunteer.date_of_birth') }}
                        </p>

                        <p class="info-value mb-0">
                            {{ $volunteerProfile->date_of_birth
                                ? $volunteerProfile->date_of_birth->format('d M Y')
                                : __('volunteer.not_provided') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <p class="info-label">
                            {{ __('volunteer.status') }}
                        </p>

                        <p class="info-value mb-0">
                            {{ $profileStatusLabels[$volunteerProfile->status]
                                ?? __('volunteer.not_provided') }}
                        </p>
                    </div>

                    <div class="mb-4">
                        <p class="info-label">
                            {{ __('volunteer.institution') }}
                        </p>

                        <p class="info-value mb-0">
                            {{ $volunteerProfile->institution
                                ?: __('volunteer.not_provided') }}
                        </p>
                    </div>

                    <button
                        type="button"
                        class="btn btn-outline-aksi w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#editProfileModal"
                    >
                        {{ __('volunteer.edit_profile') }}
                    </button>

                </div>
            </div>

            <div class="col-lg-8">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                    <div>
                        <h2 class="dashboard-section-title mb-1">
                            {{ __('volunteer.my_applications') }}
                        </h2>

                        <p class="text-muted mb-0">
                            {{ __('volunteer.applications_description') }}
                        </p>
                    </div>

                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                        {{ __('volunteer.applications_count', [
                            'count' => $applications->total()
                        ]) }}
                    </span>

                </div>

                @forelse($applications as $application)

                    @php
                        $activity = $application->activity;
                        $status = $application->status;
                    @endphp

                    <div class="application-item">

                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">

                            <div>
                                <h3 class="mb-2">
                                    {{ $activity->title }}
                                </h3>

                                <p class="text-muted small mb-0">
                                    {{ $activity->organizationProfile->organization_name }}
                                </p>
                            </div>

                            <span class="status-badge status-{{ $status }}">
                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                            </span>

                        </div>

                        <div class="row g-3 mb-3">

                            <div class="col-sm-6">
                                <p class="info-label">
                                    {{ __('volunteer.activity_date') }}
                                </p>

                                <p class="info-value mb-0">
                                    {{ $activity->activity_date->format('d M Y') }}
                                </p>
                            </div>

                            <div class="col-sm-6">
                                <p class="info-label">
                                    {{ __('volunteer.location') }}
                                </p>

                                <p class="info-value mb-0">
                                    {{ $activity->location }}
                                </p>
                            </div>

                        </div>

                        @if($application->assigned_task)

                            <div class="bg-light rounded-3 p-3 mb-3">
                                <p class="fw-bold small mb-1">
                                    {{ __('volunteer.assigned_task') }}
                                </p>

                                <p class="text-muted small mb-0">
                                    {{ $application->assigned_task }}
                                </p>
                            </div>

                        @endif

                        @if($status === 'pending')

                            <p class="small text-muted mb-0">
                                {{ __('volunteer.pending_message') }}
                            </p>

                        @elseif($status === 'approved')

                            <p class="small text-muted mb-0">
                                {{ __('volunteer.approved_message') }}
                            </p>

                        @elseif($status === 'rejected')

                            <p class="small text-muted mb-0">
                                {{ __('volunteer.rejected_message') }}
                            </p>

                        @elseif($status === 'absent')

                            <p class="small text-muted mb-0">
                                {{ __('volunteer.absent_message') }}
                            </p>

                        @elseif($status === 'completed')

                            <p class="small text-success fw-semibold mb-3">
                                {{ __('volunteer.completed_message') }}
                            </p>

                            @if($application->organizationReview)

                                <div class="bg-light rounded-3 p-3">

                                    <p class="fw-bold small mb-2">
                                        {{ __('volunteer.your_review') }}
                                    </p>

                                    <p class="text-warning mb-1">
                                        {{ str_repeat(
                                            '★',
                                            $application->organizationReview->rating
                                        ) }}
                                    </p>

                                    <p class="small text-muted mb-0">
                                        {{ $application->organizationReview->review }}
                                    </p>

                                </div>

                            @else

                                <form
                                    action="{{ route('volunteer.reviews.store', $application) }}"
                                    method="POST"
                                    class="border-top pt-3 mt-3"
                                >
                                    @csrf

                                    <h4 class="h6 fw-bold mb-3">
                                        {{ __('volunteer.review_organization') }}
                                    </h4>

                                    <div class="mb-3">

                                        <label class="form-label fw-semibold">
                                            {{ __('volunteer.rating') }}
                                        </label>

                                        <select
                                            name="rating"
                                            class="form-select"
                                            required
                                        >
                                            <option value="">
                                                {{ __('volunteer.choose_rating') }}
                                            </option>

                                            @for($rating = 5; $rating >= 1; $rating--)
                                                <option value="{{ $rating }}">
                                                    {{ $rating }} / 5
                                                </option>
                                            @endfor
                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label fw-semibold">
                                            {{ __('volunteer.your_review') }}
                                        </label>

                                        <textarea
                                            name="review"
                                            class="form-control"
                                            rows="3"
                                            placeholder="{{ __('volunteer.review_placeholder') }}"
                                        ></textarea>

                                    </div>

                                    <button
                                        type="submit"
                                        class="btn btn-aksi"
                                    >
                                        {{ __('volunteer.submit_review') }}
                                    </button>

                                </form>

                            @endif

                        @endif

                        @if($activity->status === 'published')

                            <div class="mt-3">
                                <a
                                    href="{{ route('activities.show', $activity) }}"
                                    class="btn btn-outline-aksi btn-sm"
                                >
                                    {{ __('volunteer.view_activity') }}
                                </a>
                            </div>

                        @endif

                    </div>

                @empty

                    <div class="dashboard-card text-center py-5">

                        <h3 class="h5 fw-bold">
                            {{ __('volunteer.no_applications') }}
                        </h3>

                        <p class="text-muted">
                            {{ __('volunteer.no_applications_description') }}
                        </p>

                        <a
                            href="{{ route('activities.index') }}"
                            class="btn btn-aksi"
                        >
                            {{ __('volunteer.find_activities') }}
                        </a>

                    </div>

                @endforelse

                <div class="mt-4">
                    {{ $applications->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>
    </div>
</section>

<div
    class="modal fade"
    id="editProfileModal"
    tabindex="-1"
    aria-labelledby="editProfileTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">

                <h2
                    class="modal-title h5 fw-bold"
                    id="editProfileTitle"
                >
                    {{ __('volunteer.edit_volunteer_profile') }}
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="{{ __('volunteer.close') }}"
                ></button>

            </div>

            <form
                action="{{ route('volunteer.profile.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="modal-body p-4">

                    <div class="mb-3">

                        <label
                            for="profile-name"
                            class="form-label"
                        >
                            {{ __('volunteer.full_name') }}
                        </label>

                        <input
                            id="profile-name"
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            for="profile-birth"
                            class="form-label"
                        >
                            {{ __('volunteer.date_of_birth') }}
                        </label>

                        <input
                            id="profile-birth"
                            type="date"
                            name="date_of_birth"
                            class="form-control"
                            value="{{ old(
                                'date_of_birth',
                                $volunteerProfile->date_of_birth?->format('Y-m-d')
                            ) }}"
                            max="{{ now()->toDateString() }}"
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            for="profile-status"
                            class="form-label"
                        >
                            {{ __('volunteer.status') }}
                        </label>

                        <select
                            id="profile-status"
                            name="status"
                            class="form-select"
                        >
                            <option value="">
                                {{ __('volunteer.select_status') }}
                            </option>

                            <option
                                value="student"
                                @selected(old('status', $volunteerProfile->status) === 'student')
                            >
                                {{ __('volunteer.student') }}
                            </option>

                            <option
                                value="employed"
                                @selected(old('status', $volunteerProfile->status) === 'employed')
                            >
                                {{ __('volunteer.employed') }}
                            </option>

                            <option
                                value="other"
                                @selected(old('status', $volunteerProfile->status) === 'other')
                            >
                                {{ __('volunteer.other') }}
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label
                            for="profile-institution"
                            class="form-label"
                        >
                            {{ __('volunteer.institution_workplace') }}
                        </label>

                        <input
                            id="profile-institution"
                            type="text"
                            name="institution"
                            class="form-control"
                            value="{{ old('institution', $volunteerProfile->institution) }}"
                        >

                    </div>

                    <div class="mb-2">

                        <label
                            for="profile-photo"
                            class="form-label"
                        >
                            {{ __('volunteer.profile_photo') }}
                        </label>

                        <input
                            id="profile-photo"
                            type="file"
                            name="profile_photo"
                            class="form-control"
                            accept="image/png,image/jpeg,image/webp"
                        >

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        {{ __('volunteer.cancel') }}
                    </button>

                    <button
                        type="submit"
                        class="btn btn-aksi"
                    >
                        {{ __('volunteer.save_changes') }}
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

@endsection
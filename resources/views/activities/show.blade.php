@extends('layouts.app')

@section('title', $activity->title)

@push('styles')
<style>
    .activity-detail-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
    }

    .detail-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        line-height: 1.2;
    }

    .detail-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .detail-cover {
        width: 100%;
        height: 310px;
        border-radius: 16px;
        background: linear-gradient(135deg, #ffe6e6, #ffd0d0);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c62828;
        font-size: 4rem;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .detail-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-label {
        color: #888888;
        font-size: 0.85rem;
        margin-bottom: 5px;
    }

    .detail-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .detail-description {
        white-space: pre-line;
        line-height: 1.85;
        color: #555555;
    }

    .detail-section-title {
        font-size: 1.3rem;
        font-weight: 800;
    }

    .category-label {
        display: inline-block;
        background: #fff0f0;
        color: #c62828;
        border-radius: 30px;
        font-weight: 700;
        padding: 7px 14px;
        font-size: 0.8rem;
    }

    .quota-progress {
        height: 10px;
        border-radius: 10px;
        background: #f1f1f1;
        overflow: hidden;
    }

    .quota-progress-bar {
        height: 100%;
        background: #c62828;
        border-radius: 10px;
    }

    .organizer-profile {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 22px;
    }

    .organizer-logo {
        width: 82px;
        height: 82px;
        min-width: 82px;
        border-radius: 16px;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        font-weight: 800;
        object-fit: cover;
        border: 1px solid #f4dada;
        flex-shrink: 0;
    }

    .organizer-name {
        font-size: 1.2rem;
        font-weight: 800;
        line-height: 1.4;
        margin-bottom: 9px;
    }

    .organizer-verified {
        display: inline-flex;
        align-items: center;
        background: #e2f6e9;
        color: #176b3d;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .organizer-description {
        line-height: 1.8;
        color: #666666;
        white-space: pre-line;
    }

    .detail-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    @media (max-width: 576px) {
        .detail-cover {
            height: 210px;
        }

        .detail-card {
            padding: 22px;
        }

        .organizer-logo {
            width: 68px;
            height: 68px;
            min-width: 68px;
            font-size: 1.8rem;
        }

        .organizer-profile {
            gap: 14px;
        }

        .organizer-name {
            font-size: 1.05rem;
        }
    }
</style>
@endpush

@section('content')

@php
    $isUpcoming = $activity->activity_date->isToday()
        || $activity->activity_date->isFuture();

    $quotaPercentage = $activity->quota > 0
        ? min(100, ($approvedCount / $activity->quota) * 100)
        : 0;

    $statusLabels = [
        'pending' => __('activities.status_pending'),
        'approved' => __('activities.status_approved'),
        'rejected' => __('activities.status_rejected'),
        'absent' => __('activities.status_absent'),
        'completed' => __('activities.status_completed'),
    ];

    $organizer = $activity->organizationProfile;
@endphp

<section class="activity-detail-header">
    <div class="container">
 
        <a
            href="{{ route('activities.index') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('activities.back_to_activities') }}</span>
        </a>

        <div class="mt-3 mb-3">
            <span class="category-label">
                {{ $activity->category }}
            </span>
        </div>

        <h1 class="detail-title mb-3">
            {{ $activity->title }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('activities.organized_by') }}
            <strong>
                {{ $organizer->organization_name }}
            </strong>
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-8">

                <div class="detail-cover">
                    @if($activity->image)
                        <img
                            src="{{ asset('storage/' . $activity->image) }}"
                            alt="{{ $activity->title }}"
                        >
                    @else
                        <span aria-hidden="true">♥</span>
                    @endif
                </div>

                <div class="detail-card">
                    <h2 class="detail-section-title mb-4">
                        {{ __('activities.about_activity') }}
                    </h2>

                    <p class="detail-description mb-0">
                        {{ $activity->description }}
                    </p>
                </div>

                <div class="detail-card">
                    <h2 class="detail-section-title mb-4">
                        {{ __('activities.activity_information') }}
                    </h2>

                    <div class="row g-4">

                        <div class="col-sm-6">
                            <p class="detail-label">
                                {{ __('activities.date') }}
                            </p>

                            <p class="detail-value mb-0">
                                {{ $activity->activity_date->format('d M Y') }}
                            </p>
                        </div>

                        <div class="col-sm-6">
                            <p class="detail-label">
                                {{ __('activities.time') }}
                            </p>

                            <p class="detail-value mb-0">
                                {{ substr($activity->start_time, 0, 5) }}
                                -
                                {{ substr($activity->end_time, 0, 5) }} WIB
                            </p>
                        </div>

                        <div class="col-sm-6">
                            <p class="detail-label">
                                {{ __('activities.location') }}
                            </p>

                            <p class="detail-value mb-0">
                                {{ $activity->location }}
                            </p>
                        </div>

                        <div class="col-sm-6">
                            <p class="detail-label">
                                {{ __('activities.minimum_age') }}
                            </p>

                            <p class="detail-value mb-0">
                                @if($activity->minimum_age)
                                    {{ __('activities.years_old', ['age' => $activity->minimum_age]) }}
                                @else
                                    {{ __('activities.no_minimum_age') }}
                                @endif
                            </p>
                        </div>

                    </div>
                </div>

                <div class="detail-card">
                    <h2 class="detail-section-title mb-3">
                        {{ __('activities.requirements') }}
                    </h2>

                    <p class="detail-description mb-0">
                        {{ $activity->requirements ?: __('activities.no_requirements') }}
                    </p>
                </div>

                <div class="detail-card">

                    <h2 class="detail-section-title mb-4">
                        {{ __('activities.about_organizer') }}
                    </h2>

                    <div class="organizer-profile">

                        @if($organizer->logo)
                            <img
                                src="{{ asset('storage/' . $organizer->logo) }}"
                                alt="Logo {{ $organizer->organization_name }}"
                                class="organizer-logo"
                                loading="lazy"
                            >
                        @else
                            <div class="organizer-logo">
                                {{ strtoupper(
                                    mb_substr(
                                        $organizer->organization_name,
                                        0,
                                        1
                                    )
                                ) }}
                            </div>
                        @endif

                        <div class="flex-grow-1">

                            <h3 class="organizer-name">
                                {{ $organizer->organization_name }}
                            </h3>

                            @if(
                                $organizer->verification_status === 'approved'
                                && !$organizer->is_suspended
                            )
                                <span class="organizer-verified">
                                    ✓ {{ __('activities.verified_organization') }}
                                </span>
                            @endif

                        </div>
                    </div>

                    <p class="organizer-description mb-4">
                        {{ $organizer->description ?: __('activities.organization_fallback') }}
                    </p>

                    <a
                        href="{{ route('organizations.show', $organizer) }}"
                        class="btn btn-outline-aksi"
                    >
                        {{ __('activities.view_organization') }}
                    </a>

                </div>

            </div>

            <div class="col-lg-4">
                <div class="detail-card">

                    <h2 class="detail-section-title mb-4">
                        {{ __('activities.join_activity') }}
                    </h2>

                    <div class="mb-3">

                        <p class="detail-label">
                            {{ __('activities.available_quota') }}
                        </p>

                        <p class="h3 fw-bold text-aksi mb-2">
                            {{ $remainingQuota }}

                            <span class="fs-6 text-muted fw-normal">
                                / {{ __('activities.spots_left', ['total' => $activity->quota]) }}
                            </span>
                        </p>

                        <div class="quota-progress">
                            <div
                                class="quota-progress-bar"
                                style="width: {{ $quotaPercentage }}%"
                            ></div>
                        </div>

                        <p class="text-muted small mt-2">
                            {{ __('activities.approved_participants', ['count' => $approvedCount]) }}
                        </p>

                    </div>

                    <hr>

                    @guest

                        <p class="text-muted">
                            {{ __('activities.login_required') }}
                        </p>

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-aksi w-100"
                        >
                            {{ __('activities.login_to_apply') }}
                        </a>

                    @else

                        @if(auth()->user()->role !== 'volunteer')

                            <div class="alert alert-info mb-0">
                                {{ __('activities.volunteer_only') }}
                            </div>

                        @elseif($existingApplication)

                            <div class="alert alert-info mb-3">
                                {{ __('activities.already_applied') }}

                                <strong class="d-block mt-2">
                                    {{ __('activities.status') }}:
                                    {{ $statusLabels[$existingApplication->status]
                                        ?? ucfirst($existingApplication->status) }}
                                </strong>
                            </div>

                            <a
                                href="{{ route('volunteer.dashboard') }}"
                                class="btn btn-outline-aksi w-100"
                            >
                                {{ __('activities.view_my_applications') }}
                            </a>

                        @elseif(!$isUpcoming)

                            <div class="alert alert-warning mb-0">
                                {{ __('activities.registration_closed') }}
                            </div>

                        @elseif($remainingQuota <= 0)

                            <div class="alert alert-warning mb-0">
                                {{ __('activities.quota_full') }}
                            </div>

                        @else

                            <form
                                action="{{ route('volunteer.activities.apply', $activity) }}"
                                method="POST"
                                data-confirm-message="{{ __('activities.confirm_apply') }}"
                                onsubmit="return confirm(this.dataset.confirmMessage)"
                            >
                                @csrf

                                <div class="mb-3">
                                    <label
                                        for="motivation"
                                        class="form-label fw-semibold"
                                    >
                                        {{ __('activities.motivation') }}
                                    </label>

                                    <textarea
                                        id="motivation"
                                        name="motivation"
                                        class="form-control"
                                        rows="4"
                                        maxlength="2000"
                                        placeholder="{{ __('activities.motivation_placeholder') }}"
                                        required
                                    >{{ old('motivation') }}</textarea>
                                </div>

                                <div class="mb-4">
                                    <label
                                        for="requirement_answer"
                                        class="form-label fw-semibold"
                                    >
                                        {{ __('activities.requirement_answer') }}
                                    </label>

                                    <textarea
                                        id="requirement_answer"
                                        name="requirement_answer"
                                        class="form-control"
                                        rows="4"
                                        maxlength="2000"
                                        placeholder="{{ __('activities.requirement_placeholder') }}"
                                    >{{ old('requirement_answer') }}</textarea>
                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-aksi w-100 py-3"
                                >
                                    {{ __('activities.apply_now') }}
                                </button>
                            </form>

                        @endif

                    @endguest

                    <p class="text-muted small mt-4 mb-0">
                        {{ __('activities.review_notice') }}
                    </p>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection
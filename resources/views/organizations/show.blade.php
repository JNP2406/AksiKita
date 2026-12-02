@extends('layouts.app')

@section('title', $organization->organization_name)

@push('styles')
<style>
    .org-detail-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 45px 0;
    }

    .org-detail-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #c62828;
        font-weight: 600;
        text-decoration: none;
        line-height: 1.3;
        transition: color .2s ease;
    }

    .org-detail-back:hover,
    .org-detail-back:focus-visible {
        color: #a51f1f;
    }

    .org-detail-back-icon {
        display: inline-block;
        font-size: 1.4rem;
        line-height: 1;
        font-weight: 500;
    }

    .org-detail-heading {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
    }

    .org-detail-logo {
        width: 95px;
        height: 95px;
        border-radius: 20px;
        object-fit: cover;
        background: #ffe5e5;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 800;
    }

    .org-detail-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .org-section-title {
        font-size: 1.35rem;
        font-weight: 800;
    }

    .org-info-label {
        font-size: 0.85rem;
        color: #888888;
        margin-bottom: 5px;
    }

    .org-info-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .org-detail-description {
        white-space: pre-line;
        line-height: 1.65;
        color: #666666;
        overflow-wrap: anywhere;
    }

    .activity-entry,
    .article-entry {
        border: 1px solid #eeeeee;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 14px;
    }

    .activity-entry h3,
    .article-entry h3 {
        font-size: 1.05rem;
        font-weight: 700;
    }

    .verified-pill {
        display: inline-block;
        padding: 7px 13px;
        background: #e2f6e9;
        color: #176b3d;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .rating-stars {
        color: #e6a100;
        font-size: 1.1rem;
        letter-spacing: 2px;
    }

    .org-rating-link {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        column-gap: 4px;
        row-gap: 2px;
        color: #555555;
        text-decoration: none;
        border-radius: 6px;
        line-height: 1.4;
        transition: color .2s ease;
    }

    .org-rating-link:hover,
    .org-rating-link:focus-visible {
        color: #c62828;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .org-rating-link .rating-arrow {
        color: #c62828;
        font-weight: 700;
        margin-left: 0;
        line-height: 1;
    }

    .org-detail-card .form-control:focus,
    .org-detail-card .form-select:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198,40,40,.1);
    }

    .article-documentation {
        width: 100%;
        max-height: 360px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #eeeeee;
        display: block;
    }
</style>
@endpush

@section('content')

@php
    $reasonLabels = [
        'fraud' => __('organizations.reason_fraud'),
        'inappropriate_behavior' => __('organizations.reason_inappropriate_behavior'),
        'misleading_information' => __('organizations.reason_misleading_information'),
        'other' => __('organizations.reason_other'),
    ];

    $previousUrl = url()->previous();

    if (\Illuminate\Support\Str::startsWith($previousUrl, url('/activities/'))) {
        session(['organization_back_url' => $previousUrl]);
    } elseif (!\Illuminate\Support\Str::startsWith($previousUrl, route('organizations.reviews', $organization))) {
        session()->forget('organization_back_url');
    }

    $cameFromActivity = session()->has('organization_back_url');
    $backUrl = $cameFromActivity
        ? session('organization_back_url')
        : route('organizations.index');
    $backLabel = $cameFromActivity
        ? __('activities.back_to_activities')
        : __('organizations.back_to_organizations');
@endphp

<section class="org-detail-header">
    <div class="container">

        <a
            href="{{ $backUrl }}"
            class="org-detail-back"
        >
            <span class="org-detail-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ $backLabel }}</span>
        </a>

        <div class="d-flex align-items-center gap-4 flex-wrap mt-3">

            @if($organization->logo)
                <img
                    src="{{ asset('storage/' . $organization->logo) }}"
                    alt="{{ $organization->organization_name }}"
                    class="org-detail-logo"
                >
            @else
                <div class="org-detail-logo">
                    {{ strtoupper(mb_substr($organization->organization_name, 0, 1)) }}
                </div>
            @endif

            <div>
                <span class="verified-pill mb-2">
                    {{ __('organizations.verified_organization') }}
                </span>

                <h1 class="org-detail-heading mb-1">
                    {{ $organization->organization_name }}
                </h1>

                <a
                    href="{{ route('organizations.reviews', $organization) }}"
                    class="org-rating-link"
                    aria-label="{{ __('organizations.view_reviews_aria', ['name' => $organization->organization_name]) }}"
                >
                    @if($organization->reviews_count > 0)

                        <span class="rating-stars">★</span>

                        <strong>
                            {{ number_format($organization->reviews_avg_rating, 1) }}
                        </strong>

                        <span>
                            / 5 —
                            {{ $organization->reviews_count }}
                            {{ $organization->reviews_count == 1
                                ? __('organizations.review_singular')
                                : __('organizations.review_plural') }}
                        </span>

                    @else

                        <span>
                            {{ __('organizations.no_reviews') }}
                        </span>

                    @endif

                    <span class="rating-arrow" aria-hidden="true">
                        &gt;
                    </span>
                </a>
            </div>
        </div>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-8">

                <div class="org-detail-card">

                    <h2 class="org-section-title mb-1">
                        {{ __('organizations.about_organization') }}
                    </h2>

                    <p class="org-detail-description mb-0">{{ trim($organization->description ?: __('organizations.description_fallback')) }}</p>

                </div>

                <div class="org-detail-card">

                    <h2 class="org-section-title mb-4">
                        {{ __('organizations.activities') }}
                    </h2>

                    @forelse($organization->activities as $activity)

                        <div class="activity-entry">

                            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-2">

                                <h3 class="mb-0">
                                    {{ $activity->title }}
                                </h3>

                                <span class="badge bg-danger-subtle text-danger">
                                    {{ $activity->category }}
                                </span>

                            </div>

                            <p class="text-muted small mb-2">
                                📅 {{ $activity->activity_date->format('d M Y') }}
                            </p>

                            <p class="text-muted small mb-3">
                                📍 {{ $activity->location }}
                            </p>

                            <a
                                href="{{ route('activities.show', $activity) }}"
                                class="btn btn-outline-aksi btn-sm"
                            >
                                {{ __('organizations.view_activity') }}
                            </a>

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            {{ __('organizations.no_published_activities') }}
                        </p>

                    @endforelse

                </div>

                <div class="org-detail-card">

                    <h2 class="org-section-title mb-4">
                        {{ __('organizations.activity_reports') }}
                    </h2>

                    @forelse($publishedArticles as $article)

                        <div class="article-entry">

                            <span class="badge bg-success-subtle text-success mb-3">
                                {{ __('organizations.published') }}
                            </span>

                            <h3 class="mb-2">
                                {{ $article->title }}
                            </h3>

                            <p class="text-muted small mb-3">
                                {{ __('organizations.published_on') }}:
                                {{ $article->published_at
                                    ? $article->published_at->format('d M Y')
                                    : __('organizations.not_available') }}
                            </p>

                            @if($article->documentation_photo)

                                <div class="mb-4">
                                    <img
                                        src="{{ asset('storage/' . $article->documentation_photo) }}"
                                        alt="{{ __('organizations.documentation_alt', ['title' => $article->title]) }}"
                                        class="article-documentation"
                                        loading="lazy"
                                    >
                                </div>

                            @endif

                            <p class="org-detail-description mb-3">{{ \Illuminate\Support\Str::limit($article->content, 350) }}</p>

                            @if($article->outcomes)

                                <p class="small text-muted mb-0">
                                    <strong>
                                        {{ __('organizations.outcomes') }}:
                                    </strong>
                                    {{ $article->outcomes }}
                                </p>

                            @endif

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            {{ __('organizations.no_published_articles') }}
                        </p>

                    @endforelse

                </div>

            </div>

            <div class="col-lg-4">

                <div class="org-detail-card">

                    <h2 class="org-section-title mb-4">
                        {{ __('organizations.organization_information') }}
                    </h2>

                    <div class="mb-3">

                        <p class="org-info-label">
                            {{ __('organizations.location') }}
                        </p>

                        <p class="org-info-value">
                            {{ $organization->address ?: __('organizations.not_provided') }}
                        </p>

                    </div>

                    <div class="mb-3">

                        <p class="org-info-label">
                            {{ __('organizations.contact_phone') }}
                        </p>

                        <p class="org-info-value">
                            {{ $organization->contact_phone ?: __('organizations.not_provided') }}
                        </p>

                    </div>

                    <div class="mb-3">

                        <p class="org-info-label">
                            {{ __('organizations.verification') }}
                        </p>

                        <span class="verified-pill">
                            {{ __('organizations.verified') }}
                        </span>

                    </div>

                    <div>

                        <p class="org-info-label">
                            {{ __('organizations.total_reviews') }}
                        </p>

                        <p class="org-info-value mb-0">
                            {{ $organization->reviews_count }}
                        </p>

                    </div>

                </div>

                <div class="org-detail-card">

                    <h2 class="org-section-title mb-3">
                        {{ __('organizations.report_organization') }}
                    </h2>

                    <p class="text-muted small mb-4">
                        {{ __('organizations.report_description') }}
                    </p>

                    @guest

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-outline-aksi w-100"
                        >
                            {{ __('organizations.login_to_report') }}
                        </a>

                    @else

                        @if(auth()->user()->role === 'volunteer')

                            <form
                                action="{{ route('volunteer.organizations.report', $organization) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                data-confirm-message="{{ __('organizations.confirm_report') }}"
                                onsubmit="return confirm(this.dataset.confirmMessage)"
                            >
                                @csrf

                                <div class="mb-3">

                                    <label
                                        for="report-reason"
                                        class="form-label fw-semibold"
                                    >
                                        {{ __('organizations.report_reason') }}
                                    </label>

                                    <select
                                        id="report-reason"
                                        name="reason"
                                        class="form-select"
                                        required
                                    >
                                        <option value="">
                                            {{ __('organizations.select_reason') }}
                                        </option>

                                        @foreach($reasonLabels as $value => $label)

                                            <option
                                                value="{{ $value }}"
                                                @selected(old('reason') === $value)
                                            >
                                                {{ $label }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="report-description"
                                        class="form-label fw-semibold"
                                    >
                                        {{ __('organizations.description') }}
                                    </label>

                                    <textarea
                                        id="report-description"
                                        name="description"
                                        class="form-control"
                                        rows="5"
                                        placeholder="{{ __('organizations.report_placeholder') }}"
                                        required
                                    >{{ old('description') }}</textarea>

                                </div>

                                <div class="mb-4">

                                    <label
                                        for="report-evidence"
                                        class="form-label fw-semibold"
                                    >
                                        {{ __('organizations.supporting_evidence') }}
                                    </label>

                                    <input
                                        id="report-evidence"
                                        type="file"
                                        name="evidence"
                                        class="form-control"
                                        accept=".pdf,.jpg,.jpeg,.png"
                                    >

                                    <p class="text-muted small mt-2 mb-0">
                                        {{ __('organizations.evidence_help') }}
                                    </p>

                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger w-100"
                                >
                                    {{ __('organizations.submit_report') }}
                                </button>

                            </form>

                        @else

                            <p class="text-muted small mb-0">
                                {{ __('organizations.volunteer_only_report') }}
                            </p>

                        @endif

                    @endguest

                </div>

            </div>

        </div>
    </div>
</section>

@endsection
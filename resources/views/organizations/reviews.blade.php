@extends('layouts.app')

@section('title', __('organizations.reviews_page_title') . ' - ' . $organization->organization_name)

@push('styles')
<style>
    .reviews-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 45px 0;
    }

    .reviews-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #c62828;
        font-weight: 600;
        text-decoration: none;
        line-height: 1.3;
        transition: color .2s ease;
    }

    .reviews-back:hover,
    .reviews-back:focus-visible {
        color: #a51f1f;
    }

    .reviews-back-icon {
        display: inline-block;
        font-size: 1.4rem;
        font-weight: 500;
        line-height: 1;
    }

    .reviews-title {
        font-size: clamp(1.8rem, 4vw, 2.6rem);
        font-weight: 800;
    }

    .reviews-summary {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 28px;
    }

    .reviews-average {
        font-size: 2.5rem;
        font-weight: 800;
        color: #c62828;
    }

    .review-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 16px;
    }

    .review-avatar {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 50%;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: 800;
    }

    .review-name {
        font-weight: 700;
        margin-bottom: 2px;
        line-height: 1.35;
    }

    .review-stars {
        color: #e6a100;
        font-size: 1.2rem;
        letter-spacing: 2px;
        line-height: 1.3;
    }

    .review-comment {
        color: #555555;
        line-height: 1.6;
        white-space: pre-line;
        overflow-wrap: anywhere;
        margin-top: 6px;
    }

    .review-activity {
        color: #888888;
        font-size: 0.85rem;
        line-height: 1.4;
        margin-bottom: 0;
    }

    .review-meta {
        margin-bottom: 6px;
    }

    .review-date {
        white-space: nowrap;
    }

    .reviews-empty {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 55px 25px;
        text-align: center;
    }

    @media (max-width: 576px) {
        .review-card {
            padding: 18px;
        }

        .review-avatar {
            width: 44px;
            height: 44px;
            min-width: 44px;
            font-size: 1rem;
        }

        .review-card .d-flex.align-items-start {
            gap: 12px !important;
        }
    }
</style>
@endpush

@section('content')

<section class="reviews-header">
    <div class="container">

        @php
            $fromOwnDashboard =
                request()->query('from') === 'dashboard'
                && auth()->check()
                && auth()->user()->role === 'organization'
                && (int) auth()->user()->organizationProfile?->id === (int) $organization->id;
        @endphp

        <a
            href="{{ $fromOwnDashboard
                ? route('organization.dashboard')
                : route('organizations.show', $organization) }}"
            class="reviews-back"
        >
            <span class="reviews-back-icon" aria-hidden="true">&lt;</span>

            <span>
                {{ $fromOwnDashboard
                    ? __('organizations.back_to_dashboard')
                    : __('organizations.back_to_organization') }}
            </span>
        </a>

        <h1 class="reviews-title mt-3 mb-2">
            {{ __('organizations.volunteer_reviews') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('organizations.reviews_intro', ['name' => $organization->organization_name]) }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="reviews-summary">

            <div class="row align-items-center g-4">

                <div class="col-md-6">

                    <h2 class="h5 fw-bold mb-3">
                        {{ __('organizations.overall_rating') }}
                    </h2>

                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        <span class="reviews-average">
                            {{ number_format(
                                $organization->reviews_avg_rating ?? 0,
                                1
                            ) }}
                        </span>

                        <div>

                            <div class="review-stars">
                                @php
                                    $averageStars = (int) round(
                                        $organization->reviews_avg_rating ?? 0
                                    );
                                @endphp

                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $averageStars ? '★' : '☆' }}
                                @endfor
                            </div>

                            <p class="text-muted small mb-0">
                                {{ __('organizations.out_of_five') }}
                            </p>

                        </div>

                    </div>

                </div>

                <div class="col-md-6 text-md-end">

                    <p class="h4 fw-bold mb-1">
                        {{ $organization->reviews_count ?? 0 }}
                    </p>

                    <p class="text-muted mb-0">
                        {{ __('organizations.total_volunteer_reviews') }}
                    </p>

                </div>

            </div>

        </div>

        <h2 class="h4 fw-bold mb-3">
            {{ __('organizations.all_reviews') }}
        </h2>

        @forelse($reviews as $review)

            @php
                $volunteerName = $review->activityApplication
                    ?->volunteerProfile
                    ?->user
                    ?->name ?? __('organizations.volunteer');

                $activityTitle = $review->activityApplication
                    ?->activity
                    ?->title;

                $rating = (int) $review->rating;

                $reviewContent = $review->review;
            @endphp

            <div class="review-card">

                <div class="d-flex align-items-start gap-3">

                    <div class="review-avatar">
                        {{ strtoupper(mb_substr($volunteerName, 0, 1)) }}
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap review-meta">

                            <div>

                                <h3 class="review-name h6">
                                    {{ $volunteerName }}
                                </h3>

                                @if($activityTitle)
                                    <p class="review-activity">
                                        {{ __('organizations.activity') }}: {{ $activityTitle }}
                                    </p>
                                @endif

                            </div>

                            <span class="text-muted small review-date">
                                {{ $review->created_at?->format('d M Y') }}
                            </span>

                        </div>

                        <div class="review-stars">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= $rating ? '★' : '☆' }}
                            @endfor
                        </div>

                        @if(filled($reviewContent))
                            <p class="review-comment mb-0">{{ trim($reviewContent) }}</p>
                        @else
                            <p class="text-muted mt-1 mb-0">
                                {{ __('organizations.no_written_comment') }}
                            </p>
                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="reviews-empty">

                <h3 class="h5 fw-bold mb-3">
                    {{ __('organizations.no_reviews_yet') }}
                </h3>

                <p class="text-muted mb-0">
                    {{ __('organizations.no_reviews_description') }}
                </p>

            </div>

        @endforelse

        @if($reviews->hasPages())
            <div class="mt-4">
                {{ $reviews->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
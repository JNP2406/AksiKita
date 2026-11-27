@extends('layouts.app')

@section('title', __('home.page_title'))

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #fff5f5 0%, #ffffff 75%);
        padding: 100px 0;
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1.5px;
    }

    .hero-description {
        max-width: 560px;
        font-size: 1.1rem;
        line-height: 1.8;
        color: #666;
    }

    .section-heading {
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 800;
    }

    .section-description {
        color: #777;
        line-height: 1.7;
    }

    .activities-scroll {
        display: flex;
        gap: 24px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        padding: 12px 4px 25px;
    }

    .activities-scroll::-webkit-scrollbar {
        height: 7px;
    }

    .activities-scroll::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 8px;
    }

    .activity-card {
        flex: 0 0 320px;
        scroll-snap-align: start;
        overflow: hidden;
        border: 1px solid #eee;
        border-radius: 16px;
        background: white;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .activity-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
    }

    .activity-image {
        height: 190px;
        background: linear-gradient(135deg, #ffe4e4, #ffc9c9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b32b2b;
        font-size: 3rem;
    }

    .activity-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .activity-category {
        background: #fff0f0;
        color: #b71c1c;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .activity-title {
        font-weight: 700;
        font-size: 1.15rem;
        line-height: 1.4;
    }

    .activity-meta {
        font-size: 0.9rem;
        color: #777;
    }

    .step-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 16px;
        padding: 32px 25px;
        height: 100%;
    }

    .step-number {
        width: 52px;
        height: 52px;
        background: #fff0f0;
        color: #c62828;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.4rem;
        margin-bottom: 24px;
    }

    .about-section {
        background-color: #fff5f5;
        border-radius: 24px;
    }

    .hero-section {
        padding: 80px 0;
    }

    .hero-visual {
        position: relative;
    }

    .hero-carousel,
    .hero-carousel .carousel-inner,
    .hero-carousel .carousel-item {
        border-radius: 22px;
        overflow: hidden;
    }

    .hero-carousel {
        box-shadow: 0 20px 55px rgba(60,20,20,.12);
    }

    .hero-carousel .carousel-item img {
        width: 100%;
        height: 420px;
        object-fit: cover;
        display: block;
    }

    .hero-carousel .carousel-caption {
        bottom: 0;
        left: 0;
        right: 0;
        text-align: left;
        padding: 50px 26px 22px;
        background: linear-gradient(transparent, rgba(0,0,0,.65));
    }

    .hero-carousel .carousel-caption strong {
        font-size: 1.05rem;
    }

    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        width: 12%;
    }

    .hero-carousel .carousel-indicators {
        margin-bottom: 10px;
    }

    @media (max-width: 991.98px) {
        .hero-section {
            padding: 65px 0;
        }

        .hero-carousel .carousel-item img {
            height: 350px;
        }
    }

    @media (max-width: 575.98px) {
        .hero-carousel .carousel-item img {
            height: 260px;
        }

        .hero-carousel .carousel-caption {
            padding: 30px 18px 14px;
        }
    }

    @media (max-width: 576px) {
        .hero-section {
            padding: 70px 0;
        }

        .activity-card {
            flex-basis: 85vw;
        }
    }
</style>
@endpush

@section('content')

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">

                <span class="badge bg-danger-subtle text-danger px-3 py-2 mb-4">
                    {{ __('home.hero_badge') }}
                </span>

                <h1 class="hero-title mb-4">
                    {{ __('home.hero_title_first') }}<br>
                    <span class="text-aksi">
                        {{ __('home.hero_title_second') }}
                    </span>
                </h1>

                <p class="hero-description mb-4">
                    {{ __('home.hero_description') }}
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a
                        href="{{ route('activities.index') }}"
                        class="btn btn-aksi btn-lg px-4"
                    >
                        {{ __('home.explore_activities') }}
                    </a>

                    <a
                        href="{{ route('organizations.index') }}"
                        class="btn btn-outline-aksi btn-lg px-4"
                    >
                        {{ __('home.explore_organizations') }}
                    </a>
                </div>
            </div>

            <div class="col-lg-6 hero-visual">
                <div
                    id="aksiHeroCarousel"
                    class="carousel slide hero-carousel"
                    data-bs-ride="carousel"
                    data-bs-interval="5000"
                    aria-label="{{ __('home.carousel_label') }}"
                >
                    <div class="carousel-indicators">
                        <button
                            type="button"
                            data-bs-target="#aksiHeroCarousel"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="{{ __('home.photo_label', ['number' => 1]) }}"
                        ></button>

                        <button
                            type="button"
                            data-bs-target="#aksiHeroCarousel"
                            data-bs-slide-to="1"
                            aria-label="{{ __('home.photo_label', ['number' => 2]) }}"
                        ></button>

                        <button
                            type="button"
                            data-bs-target="#aksiHeroCarousel"
                            data-bs-slide-to="2"
                            aria-label="{{ __('home.photo_label', ['number' => 3]) }}"
                        ></button>
                    </div>

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img
                                src="{{ asset('images/home/gotong-royong-1.jpg') }}"
                                alt="{{ __('home.photo_alt_1') }}"
                                fetchpriority="high"
                            >
                            <div class="carousel-caption d-none d-sm-block">
                                <strong>{{ __('home.carousel_caption_1') }}</strong>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img
                                src="{{ asset('images/home/gotong-royong-2.jpg') }}"
                                alt="{{ __('home.photo_alt_2') }}"
                                loading="lazy"
                            >
                            <div class="carousel-caption d-none d-sm-block">
                                <strong>{{ __('home.carousel_caption_2') }}</strong>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <img
                                src="{{ asset('images/home/gotong-royong-3.jpg') }}"
                                alt="{{ __('home.photo_alt_3') }}"
                                loading="lazy"
                            >
                            <div class="carousel-caption d-none d-sm-block">
                                <strong>{{ __('home.carousel_caption_3') }}</strong>
                            </div>
                        </div>
                    </div>

                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#aksiHeroCarousel"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">
                            {{ __('home.previous') }}
                        </span>
                    </button>

                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#aksiHeroCarousel"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">
                            {{ __('home.next') }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="featured-activities">
    <div class="container">

        <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
            <div>
                <p class="text-aksi fw-bold mb-2">
                    {{ __('home.get_involved') }}
                </p>

                <h2 class="section-heading mb-2">
                    {{ __('home.featured_activities') }}
                </h2>

                <p class="section-description mb-0">
                    {{ __('home.featured_description') }}
                </p>
            </div>

            <a
                href="{{ route('activities.index') }}"
                class="btn btn-outline-aksi d-none d-md-inline-block"
            >
                {{ __('home.view_all') }}
            </a>
        </div>

        @php
            $homeActivities = $featuredActivities
                ?? $activities
                ?? collect();
        @endphp

        @if($homeActivities->isNotEmpty())
            <div class="activities-scroll">

                @foreach($homeActivities as $activity)
                    <div class="activity-card">

                        <div class="activity-image">
                            @if($activity->image)
                                <img
                                    src="{{ asset('storage/' . $activity->image) }}"
                                    alt="{{ $activity->title }}"
                                >
                            @else
                                <span aria-hidden="true">♥</span>
                            @endif
                        </div>

                        <div class="p-4">

                            <span class="activity-category">
                                {{ $activity->category }}
                            </span>

                            <h3 class="activity-title mt-3 mb-2">
                                {{ $activity->title }}
                            </h3>

                            <p class="activity-meta mb-2">
                                {{ $activity->organizationProfile->organization_name ?? __('home.organization_fallback') }}
                            </p>

                            <p class="activity-meta mb-1">
                                📍 {{ $activity->location }}
                            </p>

                            <p class="activity-meta mb-3">
                                📅 {{ $activity->activity_date->format('d M Y') }}
                            </p>

                            <a
                                href="{{ route('activities.show', $activity) }}"
                                class="btn btn-aksi w-100"
                            >
                                {{ __('home.view_details') }}
                            </a>

                        </div>
                    </div>
                @endforeach

            </div>
        @else

            <div class="text-center bg-white border rounded-4 p-5">
                <h4 class="fw-bold">
                    {{ __('home.no_activities_title') }}
                </h4>

                <p class="text-muted mb-0">
                    {{ __('home.no_activities_description') }}
                </p>
            </div>

        @endif

        <div class="text-center mt-3 d-md-none">
            <a
                href="{{ route('activities.index') }}"
                class="btn btn-outline-aksi"
            >
                {{ __('home.view_all_activities') }}
            </a>
        </div>

    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-4">

        <div class="text-center mb-5">
            <p class="text-aksi fw-bold mb-2">
                {{ __('home.how_it_works') }}
            </p>

            <h2 class="section-heading">
                {{ __('home.start_making_difference') }}
            </h2>

            <p class="section-description">
                {{ __('home.how_description') }}
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h4 class="fw-bold">
                        {{ __('home.step1_title') }}
                    </h4>
                    <p class="section-description mb-0">
                        {{ __('home.step1_description') }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">02</div>
                    <h4 class="fw-bold">
                        {{ __('home.step2_title') }}
                    </h4>
                    <p class="section-description mb-0">
                        {{ __('home.step2_description') }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">03</div>
                    <h4 class="fw-bold">
                        {{ __('home.step3_title') }}
                    </h4>
                    <p class="section-description mb-0">
                        {{ __('home.step3_description') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="py-5" id="about">
    <div class="container">
        <div class="about-section p-4 p-md-5">
            <div class="row align-items-center g-4">

                <div class="col-lg-8">
                    <p class="text-aksi fw-bold mb-2">
                        {{ __('home.about_label') }}
                    </p>

                    <h2 class="section-heading mb-3">
                        {{ __('home.about_title') }}
                    </h2>

                    <p class="section-description mb-3">
                        {{ __('home.about_paragraph_1') }}
                    </p>

                    <p class="section-description mb-0">
                        {{ __('home.about_paragraph_2') }}
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a
                        href="{{ route('activities.index') }}"
                        class="btn btn-aksi btn-lg px-4"
                    >
                        {{ __('home.join_movement') }}
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
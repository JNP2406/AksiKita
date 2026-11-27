@extends('layouts.app')

@section('title', __('activities.page_title'))

@push('styles')
<style>
    .activities-header {
        padding: 60px 0;
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        border-bottom: 1px solid #f2e8e8;
    }

    .activities-heading {
        font-weight: 800;
        font-size: clamp(2rem, 4vw, 3rem);
    }

    .section-heading {
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 800;
    }

    .activities-description {
        color: #777777;
        line-height: 1.7;
    }

    .activities-results {
        padding: 45px 0 65px;
    }

    .location-filter {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 30px;
    }

    .location-filter .form-control {
        border-radius: 9px;
        padding: 12px 15px;
    }

    .location-filter .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    .activity-list-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        transition: transform .2s, box-shadow .2s;
    }

    .activity-list-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .07);
    }

    .activity-cover {
        height: 205px;
        background: linear-gradient(135deg, #ffe6e6, #ffd0d0);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c62828;
        font-size: 3rem;
        overflow: hidden;
    }

    .activity-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .category-label {
        display: inline-block;
        padding: 6px 12px;
        background: #fff0f0;
        color: #b71c1c;
        border-radius: 30px;
        font-size: .78rem;
        font-weight: 700;
    }

    .activity-name {
        font-weight: 800;
        font-size: 1.2rem;
        line-height: 1.4;
    }

    .activity-information {
        font-size: .9rem;
        color: #777777;
    }

    .activity-description {
        color: #666666;
        font-size: .93rem;
        line-height: 1.7;
    }

    @media (max-width: 767px) {
        .activities-header {
            padding: 45px 0;
        }

        .activities-results {
            padding-top: 30px;
        }

        .location-filter {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')

<section class="activities-header">
    <div class="container">
        <p class="text-aksi fw-bold mb-2">
            {{ __('activities.get_involved') }}
        </p>

        <h1 class="activities-heading mb-3">
            {{ __('activities.heading_first') }}
            <span class="text-aksi">
                {{ __('activities.heading_second') }}
            </span>
        </h1>

        <p class="activities-description mb-0">
            {{ __('activities.heading_description') }}
        </p>
    </div>
</section>

<section class="activities-results">
    <div class="container">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <h2 class="section-heading mb-2">
                    {{ __('activities.available_activities') }}
                </h2>

                <p class="activities-description mb-0">
                    {{ __('activities.available_description') }}
                </p>
            </div>

            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                {{ __('activities.activities_count', ['count' => $activities->total()]) }}
            </span>
        </div>

        <div class="location-filter">
            <form
                action="{{ route('activities.index') }}"
                method="GET"
            >
                <div class="row g-3 align-items-end">

                    <div class="col-lg-8">
                        <label
                            for="location"
                            class="form-label fw-bold mb-2"
                        >
                            {{ __('activities.filter_location') }}
                        </label>

                        <input
                            type="text"
                            id="location"
                            name="location"
                            class="form-control"
                            placeholder="{{ __('activities.location_placeholder') }}"
                            value="{{ request('location') }}"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-lg-4">
                        <div class="d-flex flex-wrap gap-2">

                            <button
                                type="submit"
                                class="btn btn-aksi flex-grow-1 py-2"
                            >
                                {{ __('activities.apply_filter') }}
                            </button>

                            <a
                                href="{{ route('activities.index') }}"
                                class="btn btn-light border flex-grow-1 py-2"
                            >
                                {{ __('activities.reset') }}
                            </a>

                        </div>
                    </div>

                </div>
            </form>
        </div>

        <div class="row g-4">

            @forelse($activities as $activity)

                <div class="col-md-6 col-xl-4">
                    <div class="activity-list-card d-flex flex-column">

                        <div class="activity-cover">
                            @if($activity->image)
                                <img
                                    src="{{ asset('storage/' . $activity->image) }}"
                                    alt="{{ $activity->title }}"
                                    loading="lazy"
                                >
                            @else
                                <span aria-hidden="true">♥</span>
                            @endif
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">

                            <div class="mb-3">
                                <span class="category-label">
                                    {{ $activity->category }}
                                </span>
                            </div>

                            <h3 class="activity-name mb-2">
                                {{ $activity->title }}
                            </h3>

                            <p class="activity-information mb-3">
                                {{ $activity->organizationProfile->organization_name }}
                            </p>

                            <p class="activity-description mb-3">
                                {{ \Illuminate\Support\Str::limit(
                                    $activity->description,
                                    115
                                ) }}
                            </p>

                            <div class="mt-auto">

                                <div class="mb-2">
                                    <span class="activity-information">
                                        📍 {{ $activity->location }}
                                    </span>
                                </div>

                                <div class="mb-2">
                                    <span class="activity-information">
                                        📅 {{ $activity->activity_date->format('d M Y') }}
                                    </span>
                                </div>

                                <div class="mb-4">
                                    <span class="activity-information">
                                        👥 {{ __('activities.quota') }}:
                                        {{ $activity->quota }}
                                        {{ __('activities.volunteers') }}
                                    </span>
                                </div>

                                <a
                                    href="{{ route('activities.show', $activity) }}"
                                    class="btn btn-aksi w-100"
                                >
                                    {{ __('activities.view_details') }}
                                </a>

                            </div>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="bg-white border rounded-4 p-5 text-center">

                        <h3 class="h5 fw-bold mb-3">
                            {{ __('activities.no_activities') }}
                        </h3>

                        <p class="text-muted mb-4">
                            {{ __('activities.no_activities_description') }}
                        </p>

                        <a
                            href="{{ route('activities.index') }}"
                            class="btn btn-aksi px-4"
                        >
                            {{ __('activities.view_all_activities') }}
                        </a>

                    </div>
                </div>

            @endforelse

        </div>

        <div class="mt-5">
            {{ $activities->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
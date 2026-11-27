@extends('layouts.app')

@section('title', __('organizations.page_title'))

@push('styles')
<style>
    .organizations-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 65px 0;
    }

    .organizations-heading {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
    }

    .org-search-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 26px;
    }

    .org-list-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 28px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .org-list-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.07);
    }

    .org-avatar {
        width: 80px;
        height: 80px;
        border-radius: 16px;
        background: #fff0f0;
        color: #c62828;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        object-fit: cover;
        flex-shrink: 0;
    }

    .org-name {
        font-size: 1.2rem;
        font-weight: 800;
        line-height: 1.4;
    }

    .org-description {
        color: #666666;
        font-size: 0.93rem;
        line-height: 1.7;
    }

    .org-meta {
        color: #777777;
        font-size: 0.9rem;
    }

    .verified-label {
        display: inline-block;
        padding: 6px 12px;
        background: #e2f6e9;
        color: #176b3d;
        border-radius: 30px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .rating-star {
        color: #e6a100;
    }

    .org-search-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198,40,40,.1);
    }
</style>
@endpush

@section('content')

<section class="organizations-header">
    <div class="container">
        <p class="text-aksi fw-bold mb-2">
            {{ __('organizations.community_label') }}
        </p>

        <h1 class="organizations-heading mb-3">
            {{ __('organizations.discover') }}
            <span class="text-aksi">
                {{ __('organizations.organizations_heading') }}
            </span>
        </h1>

        <p class="text-muted mb-0">
            {{ __('organizations.hero_description') }}
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="org-search-card mb-5">
            <h2 class="h5 fw-bold mb-4">
                {{ __('organizations.find_organizations') }}
            </h2>

            <form
                action="{{ route('organizations.index') }}"
                method="GET"
            >
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label
                            for="organization-search"
                            class="form-label fw-semibold"
                        >
                            {{ __('organizations.organization_name') }}
                        </label>

                        <input
                            type="text"
                            id="organization-search"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="{{ __('organizations.search_placeholder') }}"
                        >
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button
                            type="submit"
                            class="btn btn-aksi flex-fill"
                        >
                            {{ __('organizations.search') }}
                        </button>

                        <a
                            href="{{ route('organizations.index') }}"
                            class="btn btn-light border"
                        >
                            {{ __('organizations.reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">
                    {{ __('organizations.verified_organizations') }}
                </h2>

                <p class="text-muted mb-0">
                    {{ __('organizations.active_organizations_description') }}
                </p>
            </div>

            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                {{ __('organizations.organizations_count', ['count' => $organizations->total()]) }}
            </span>
        </div>

        <div class="row g-4">

            @forelse($organizations as $organization)
                <div class="col-md-6 col-xl-4">
                    <div class="org-list-card">

                        <div class="d-flex align-items-start gap-3 mb-4">
                            @if($organization->logo)
                                <img
                                    src="{{ asset('storage/' . $organization->logo) }}"
                                    alt="{{ $organization->organization_name }}"
                                    class="org-avatar"
                                >
                            @else
                                <div class="org-avatar">
                                    {{ strtoupper(substr($organization->organization_name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="flex-grow-1">
                                <h3 class="org-name mb-2">
                                    {{ $organization->organization_name }}
                                </h3>

                                <span class="verified-label">
                                    {{ __('organizations.verified_organization') }}
                                </span>
                            </div>
                        </div>

                        <p class="org-description mb-4">
                            {{ \Illuminate\Support\Str::limit(
                                $organization->description
                                    ?: __('organizations.description_fallback'),
                                150
                            ) }}
                        </p>

                        <div class="mt-auto">

                            <div class="mb-3">
                                <p class="org-meta mb-2">
                                    📍 {{ $organization->address ?: __('organizations.address_not_provided') }}
                                </p>

                                <p class="org-meta mb-0">
                                    @if($organization->reviews_count > 0)
                                        <span class="rating-star">★</span>

                                        <strong class="text-dark">
                                            {{ number_format($organization->reviews_avg_rating, 1) }}
                                        </strong>

                                        / 5
                                        ({{ __('organizations.reviews_count', ['count' => $organization->reviews_count]) }})
                                    @else
                                        <span class="text-muted">
                                            {{ __('organizations.no_reviews') }}
                                        </span>
                                    @endif
                                </p>
                            </div>

                            <a
                                href="{{ route('organizations.show', $organization) }}"
                                class="btn btn-aksi w-100"
                            >
                                {{ __('organizations.view_organization') }}
                            </a>

                        </div>

                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="bg-white border rounded-4 p-5 text-center">
                        <h3 class="h5 fw-bold mb-3">
                            {{ __('organizations.no_organizations') }}
                        </h3>

                        <p class="text-muted mb-4">
                            {{ __('organizations.no_organizations_description') }}
                        </p>

                        <a
                            href="{{ route('organizations.index') }}"
                            class="btn btn-aksi"
                        >
                            {{ __('organizations.view_all_organizations') }}
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

        <div class="mt-5">
            {{ $organizations->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
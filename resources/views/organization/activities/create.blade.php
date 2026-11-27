@extends('layouts.app')

@section('title', __('organization.create_activity_title'))

@push('styles')
<style>
    .activity-form-header {
        padding: 55px 0;
        background: linear-gradient(135deg, #fff1f1, #ffffff);
    }

    .activity-form-heading {
        font-size: clamp(2rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .activity-form-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        padding: 35px;
    }

    .activity-form-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    @media (max-width: 576px) {
        .activity-form-card {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')

<section class="activity-form-header">
    <div class="container">

        <a
            href="{{ route('organization.dashboard') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('organization.back_to_dashboard') }}</span>
        </a>

        <h1 class="activity-form-heading mt-2 mb-3">
            {{ __('organization.create_activity_heading') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('organization.create_activity_description') }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                @if(auth()->user()->organizationProfile?->is_suspended)

                    <div class="alert alert-danger rounded-4">
                        {{ __('organization.create_suspended_notice') }}
                    </div>

                @else

                    <div class="alert alert-info rounded-4 mb-4">
                        {{ __('organization.create_draft_notice') }}
                    </div>

                    <div class="activity-form-card">

                        <form
                            action="{{ route('organization.activities.store') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            @include('organization.activities._form')

                            <hr class="my-4">

                            <div class="d-flex justify-content-end flex-wrap gap-3">

                                <a
                                    href="{{ route('organization.dashboard') }}"
                                    class="btn btn-light border px-4"
                                >
                                    {{ __('organization.cancel') }}
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-aksi px-4"
                                >
                                    {{ __('organization.save_as_draft') }}
                                </button>

                            </div>

                        </form>

                    </div>

                @endif

            </div>
        </div>
    </div>
</section>

@endsection
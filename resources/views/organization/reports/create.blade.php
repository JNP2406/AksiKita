@extends('layouts.app')

@section('title', __('organization.create_report_title'))

@push('styles')
<style>
    .report-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .report-heading {
        font-size: clamp(1.9rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .report-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        padding: 35px;
    }

    .report-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    .report-info {
        background: #fff7f7;
        border: 1px solid #f5dada;
        border-radius: 14px;
        padding: 20px;
    }

    @media(max-width: 576px) {
        .report-card {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')

@php
    $organization = auth()->user()->organizationProfile;
    $isSuspended = (bool) $organization->is_suspended;

    $activityStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
        'completed' => __('organization.status_completed'),
        'cancelled' => __('organization.status_cancelled'),
    ];
@endphp

<section class="report-header">
    <div class="container">

        <a
            href="{{ route('organization.dashboard') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('organization.back_to_dashboard') }}</span>
        </a>

        <p class="text-aksi fw-bold mt-2 mb-2">
            {{ __('organization.activity_documentation_label') }}
        </p>

        <h1 class="report-heading mb-3">
            {{ __('organization.create_report_title') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('organization.create_report_description') }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="report-info mb-4">

                    <h2 class="h6 fw-bold mb-3">
                        {{ __('organization.related_activity') }}
                    </h2>

                    <h3 class="h5 fw-bold mb-2">
                        {{ $activity->title }}
                    </h3>

                    <p class="text-muted small mb-2">
                        {{ $activity->activity_date->format('d M Y') }}
                        · {{ $activity->location }}
                    </p>

                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                        {{ $activityStatusLabels[$activity->status]
                            ?? ucfirst($activity->status) }}
                    </span>

                </div>

                @if($isSuspended)

                    <div class="alert alert-danger rounded-4">
                        {{ __('organization.create_report_suspended_notice') }}
                    </div>

                @else

                    <div class="alert alert-info rounded-4 mb-4">
                        {{ __('organization.create_report_draft_notice') }}
                    </div>

                    @if($errors->any())

                        <div class="alert alert-danger rounded-4">

                            <strong>
                                {{ __('organization.check_report_form') }}
                            </strong>

                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                    @endif

                    <div class="report-card">

                        <h2 class="h5 fw-bold mb-4">
                            {{ __('organization.report_information') }}
                        </h2>

                        <form
                            action="{{ route('organization.reports.store', $activity) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            @include('organization.reports._form')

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
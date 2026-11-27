@extends('layouts.app')

@section('title', __('organization.edit_activity_title'))

@push('styles')
<style>
    .activity-edit-header {
        padding: 55px 0;
        background: linear-gradient(135deg, #fff1f1, #ffffff);
    }

    .activity-edit-heading {
        font-size: clamp(2rem, 4vw, 2.7rem);
        font-weight: 800;
    }

    .activity-edit-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 18px;
        padding: 35px;
    }

    .activity-edit-card .form-control:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 .2rem rgba(198, 40, 40, .1);
    }

    @media (max-width: 576px) {
        .activity-edit-card {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')

@php
    $organization = auth()->user()->organizationProfile;

    $isSuspended = (bool) $organization->is_suspended;

    $hasApplications = $activity->applications()->exists();
    $hasReports = $activity->reports()->exists();

    $canEdit = !$isSuspended
        && ($activity->status === 'draft' || !$hasApplications)
        && !$activity->activity_date->isBefore(today());

    $canDelete = !$isSuspended
        && !$hasApplications
        && !$hasReports;

    $activityStatusLabels = [
        'draft' => __('organization.status_draft'),
        'published' => __('organization.status_published'),
        'completed' => __('organization.status_completed'),
        'cancelled' => __('organization.status_cancelled'),
    ];
@endphp

<section class="activity-edit-header">
    <div class="container">

        <a
            href="{{ route('organization.dashboard') }}"
            class="aksi-back-link"
        >
            <span class="aksi-back-icon" aria-hidden="true">&lt;</span>
            <span>{{ __('organization.back_to_dashboard') }}</span>
        </a>

        <h1 class="activity-edit-heading mt-2 mb-3">
            {{ __('organization.edit_activity_title') }}
        </h1>

        <p class="text-muted mb-3">
            {{ $activity->title }}
        </p>

        <span class="badge bg-danger-subtle text-danger px-3 py-2">
            {{ __('organization.status_label') }}:
            {{ $activityStatusLabels[$activity->status]
                ?? ucfirst($activity->status) }}
        </span>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                @if($isSuspended)

                    <div class="alert alert-danger rounded-4">
                        {{ __('organization.edit_suspended_notice') }}
                    </div>

                @endif

                @if(!$canEdit)

                    <div class="alert alert-warning rounded-4">
                        {{ __('organization.edit_unavailable_notice') }}
                    </div>

                @else

                    <div class="activity-edit-card mb-4">

                        <h2 class="h5 fw-bold mb-4">
                            {{ __('organization.activity_information') }}
                        </h2>

                        <form
                            action="{{ route('organization.activities.update', $activity) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            @method('PUT')

                            @include('organization.activities._form', [
                                'activity' => $activity
                            ])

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
                                    {{ __('organization.save_changes') }}
                                </button>

                            </div>

                        </form>

                    </div>

                @endif

                @if($canDelete)

                    <div class="border border-danger-subtle rounded-4 p-4 bg-white">

                        <h2 class="h5 fw-bold text-danger mb-3">
                            {{ __('organization.danger_zone') }}
                        </h2>

                        <p class="text-muted small">
                            {{ __('organization.delete_activity_warning') }}
                        </p>

                        <form
                            action="{{ route('organization.activities.destroy', $activity) }}"
                            method="POST"
                            data-confirm-message="{{ __('organization.confirm_delete_activity') }}"
                            onsubmit="return confirm(this.dataset.confirmMessage)"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-outline-danger"
                            >
                                {{ __('organization.delete_activity') }}
                            </button>

                        </form>

                    </div>

                @endif

            </div>
        </div>
    </div>
</section>

@endsection
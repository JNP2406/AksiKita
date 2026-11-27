@extends('layouts.app')

@section('title', __('admin.organization_management_title'))

@push('styles')
<style>
    .management-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 48px 0;
    }

    .management-title {
        font-weight: 800;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
    }

    .management-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 24px;
    }

    .organization-item {
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 16px;
        background: #ffffff;
    }

    .organization-name {
        font-size: 1.15rem;
        font-weight: 700;
    }

    .organization-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .status-approved {
        background: #e2f6e9;
        color: #176b3d;
    }

    .status-pending {
        background: #fff1d6;
        color: #8a5900;
    }

    .status-rejected,
    .status-suspended {
        background: #ffe5e5;
        color: #af2929;
    }
</style>
@endpush

@section('content')

@php
    $statusClasses = [
        'pending' => 'status-pending',
        'approved' => 'status-approved',
        'rejected' => 'status-rejected',
    ];

    $statusLabels = [
        'pending' => __('admin.status_pending'),
        'approved' => __('admin.status_approved'),
        'rejected' => __('admin.status_rejected'),
    ];
@endphp

<section class="management-header">
    <div class="container">

        <p class="text-aksi fw-bold mb-2">
            {{ __('admin.management_label') }}
        </p>

        <h1 class="management-title mb-3">
            {{ __('admin.organization_management_title') }}
        </h1>

        <p class="text-muted mb-0">
            {{ __('admin.organization_management_description') }}
        </p>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <h2 class="h4 fw-bold mb-0">
                {{ __('admin.registered_organizations') }}
            </h2>

            <a
                href="{{ route('admin.dashboard') }}"
                class="btn btn-outline-aksi"
            >
                {{ __('admin.back_to_dashboard') }}
            </a>

        </div>

        <div class="management-card mb-4">

            <form
                method="GET"
                action="{{ route('admin.organizations.index') }}"
            >

                <div class="row g-3 align-items-end">

                    <div class="col-md-8">

                        <label
                            for="status-filter"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.verification_status') }}
                        </label>

                        <select
                            id="status-filter"
                            name="status"
                            class="form-select"
                        >

                            <option value="">
                                {{ __('admin.all_organizations') }}
                            </option>

                            <option
                                value="pending"
                                @selected(request('status') === 'pending')
                            >
                                {{ __('admin.status_pending') }}
                            </option>

                            <option
                                value="approved"
                                @selected(request('status') === 'approved')
                            >
                                {{ __('admin.status_approved') }}
                            </option>

                            <option
                                value="rejected"
                                @selected(request('status') === 'rejected')
                            >
                                {{ __('admin.status_rejected') }}
                            </option>

                        </select>

                    </div>

                    <div class="col-md-4 d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-aksi flex-fill"
                        >
                            {{ __('admin.apply_filter') }}
                        </button>

                        <a
                            href="{{ route('admin.organizations.index') }}"
                            class="btn btn-light border"
                        >
                            {{ __('admin.reset') }}
                        </a>

                    </div>

                </div>

            </form>
        </div>

        <p class="text-muted small mb-3">
            {{ __('admin.organizations_found', [
                'count' => $organizations->total()
            ]) }}
        </p>

        @forelse($organizations as $organization)

            @php
                $suspended = $organization->is_suspended;
            @endphp

            <div class="organization-item">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div class="flex-grow-1">

                        <h3 class="organization-name mb-2">
                            {{ $organization->organization_name }}
                        </h3>

                        <p class="text-muted small mb-2">
                            {{ $organization->user->email }}
                        </p>

                        <p class="text-muted small mb-3">
                            {{ $organization->address
                                ?: __('admin.address_not_provided') }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">

                            <span class="organization-status {{
                                $statusClasses[$organization->verification_status]
                                    ?? 'status-pending'
                            }}">
                                {{ $statusLabels[$organization->verification_status]
                                    ?? __('admin.status_unknown') }}
                            </span>

                            @if($suspended)

                                <span class="organization-status status-suspended">
                                    {{ __('admin.status_suspended') }}
                                </span>

                            @endif

                        </div>

                    </div>

                    <a
                        href="{{ route('admin.organizations.show', $organization) }}"
                        class="btn btn-aksi"
                    >
                        {{ __('admin.view_details') }}
                    </a>

                </div>

            </div>

        @empty

            <div class="management-card text-center py-5">

                <h3 class="h5 fw-bold">
                    {{ __('admin.no_organizations_found') }}
                </h3>

                <p class="text-muted mb-0">
                    {{ __('admin.no_organizations_description') }}
                </p>

            </div>

        @endforelse

        <div class="mt-4">
            {{ $organizations->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

@endsection
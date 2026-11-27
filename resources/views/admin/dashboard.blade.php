@extends('layouts.app')

@section('title', __('admin.dashboard_title'))

@push('styles')
<style>
    .admin-header {
        background: linear-gradient(135deg, #fff1f1, #ffffff);
        padding: 55px 0;
        border-bottom: 1px solid #f1e5e5;
    }

    .admin-heading {
        font-size: clamp(1.8rem, 4vw, 2.6rem);
        font-weight: 800;
    }

    .admin-card {
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 16px;
        padding: 26px;
        height: 100%;
    }

    .stat-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #777777;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #c62828;
        line-height: 1.2;
    }

    .section-heading {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .admin-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 20px;
        background: #ffffff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        height: 100%;
    }

    .admin-action h3 {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .chart-wrapper {
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .monthly-chart {
        min-width: 620px;
        height: 255px;
        display: flex;
        align-items: stretch;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #eeeeee;
    }

    .chart-column {
        flex: 1;
        min-width: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .chart-bar-area {
        height: 175px;
        width: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .chart-bar {
        width: 65%;
        max-width: 36px;
        min-height: 4px;
        background: #c62828;
        border-radius: 7px 7px 0 0;
    }

    .chart-month {
        font-size: 0.72rem;
        color: #777777;
        text-align: center;
    }

    .chart-total {
        font-size: 0.8rem;
        font-weight: 700;
    }

    .admin-info {
        color: #777777;
        font-size: 0.9rem;
    }

    @media (max-width: 576px) {
        .admin-header {
            padding: 35px 0;
        }

        .admin-card {
            padding: 20px;
        }

        .admin-action {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')

@php
    $maxMonthlyReports = max(
        1,
        (int) $monthlyReports->max('total')
    );

    $monthNumbers = [
        'january' => 1,
        'february' => 2,
        'march' => 3,
        'april' => 4,
        'may' => 5,
        'june' => 6,
        'july' => 7,
        'august' => 8,
        'september' => 9,
        'october' => 10,
        'november' => 11,
        'december' => 12,

        'januari' => 1,
        'februari' => 2,
        'maret' => 3,
        'mei' => 5,
        'juni' => 6,
        'juli' => 7,
        'agustus' => 8,
        'oktober' => 10,
        'desember' => 12,

        'jan' => 1,
        'feb' => 2,
        'mar' => 3,
        'apr' => 4,
        'jun' => 6,
        'jul' => 7,
        'aug' => 8,
        'agu' => 8,
        'sep' => 9,
        'sept' => 9,
        'oct' => 10,
        'okt' => 10,
        'nov' => 11,
        'dec' => 12,
        'des' => 12,
    ];
@endphp

<section class="admin-header">
    <div class="container">

        <p class="fw-bold text-aksi mb-2">
            {{ __('admin.dashboard_label') }}
        </p>

        <h1 class="admin-heading mb-3">
            {{ __('admin.welcome', ['name' => auth()->user()->name]) }}
        </h1>

        <p class="text-muted mb-4">
            {{ __('admin.dashboard_description') }}
        </p>

        <button
            type="button"
            class="btn btn-outline-aksi px-4"
            data-bs-toggle="modal"
            data-bs-target="#editAdminModal"
        >
            {{ __('admin.edit_admin_profile') }}
        </button>

    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row g-4 mb-5">

            <div class="col-sm-6 col-xl-4">
                <div class="admin-card">

                    <p class="stat-label">
                        {{ __('admin.total_volunteers') }}
                    </p>

                    <div class="stat-value">
                        {{ number_format($totalVolunteers) }}
                    </div>

                    <p class="admin-info mt-2 mb-0">
                        {{ __('admin.total_volunteers_description') }}
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="admin-card">

                    <p class="stat-label">
                        {{ __('admin.total_organizations') }}
                    </p>

                    <div class="stat-value">
                        {{ number_format($totalOrganizations) }}
                    </div>

                    <p class="admin-info mt-2 mb-0">
                        {{ __('admin.total_organizations_description') }}
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="admin-card">

                    <p class="stat-label">
                        {{ __('admin.pending_organizations') }}
                    </p>

                    <div class="stat-value">
                        {{ number_format($pendingOrganizations) }}
                    </div>

                    <p class="admin-info mt-2 mb-0">
                        {{ __('admin.pending_organizations_description') }}
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="admin-card">

                    <p class="stat-label">
                        {{ __('admin.pending_violation_reports') }}
                    </p>

                    <div class="stat-value">
                        {{ number_format($pendingReports) }}
                    </div>

                    <p class="admin-info mt-2 mb-0">
                        {{ __('admin.pending_violation_reports_description') }}
                    </p>

                </div>
            </div>

            <div class="col-sm-6 col-xl-4">
                <div class="admin-card">

                    <p class="stat-label">
                        {{ __('admin.published_articles') }}
                    </p>

                    <div class="stat-value">
                        {{ number_format($publishedReports) }}
                    </div>

                    <p class="admin-info mt-2 mb-0">
                        {{ __('admin.published_articles_description') }}
                    </p>

                </div>
            </div>

        </div>

        <div class="mb-5">

            <h2 class="section-heading mb-2">
                {{ __('admin.platform_management') }}
            </h2>

            <p class="text-muted mb-4">
                {{ __('admin.platform_management_description') }}
            </p>

            <div class="row g-4">

                <div class="col-lg-6">
                    <div class="admin-action">

                        <div>
                            <h3 class="mb-2">
                                {{ __('admin.organization_verification') }}
                            </h3>

                            <p class="text-muted small mb-2">
                                {{ __('admin.organization_verification_description') }}
                            </p>

                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                {{ $pendingOrganizations }}
                                {{ __('admin.pending') }}
                            </span>
                        </div>

                        <a
                            href="{{ route('admin.organizations.index') }}"
                            class="btn btn-aksi text-nowrap"
                        >
                            {{ __('admin.manage') }}
                        </a>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="admin-action">

                        <div>
                            <h3 class="mb-2">
                                {{ __('admin.violation_reports') }}
                            </h3>

                            <p class="text-muted small mb-2">
                                {{ __('admin.violation_reports_description') }}
                            </p>

                            <span class="badge bg-danger-subtle text-danger">
                                {{ $pendingReports }}
                                {{ __('admin.pending') }}
                            </span>
                        </div>

                        <a
                            href="{{ route('admin.reports.index') }}"
                            class="btn btn-aksi text-nowrap"
                        >
                            {{ __('admin.manage') }}
                        </a>

                    </div>
                </div>

            </div>
        </div>

        <div class="admin-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

                <div>
                    <h2 class="section-heading mb-2">
                        {{ __('admin.monthly_published_articles') }}
                    </h2>

                    <p class="text-muted mb-0">
                        {{ __('admin.monthly_published_articles_description') }}
                    </p>
                </div>

                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                    {{ now()->year }}
                </span>

            </div>

            <div class="chart-wrapper">
                <div class="monthly-chart">

                    @foreach($monthlyReports as $item)

                        @php
                            $barHeight = $item['total'] > 0
                                ? ($item['total'] / $maxMonthlyReports) * 100
                                : 0;

                            $originalMonth = (string) $item['month'];
                            $monthKey = strtolower(trim($originalMonth));

                            $monthNumber = $monthNumbers[$monthKey] ?? null;

                            $monthDate = $monthNumber
                                ? \Carbon\Carbon::create(
                                    now()->year,
                                    $monthNumber,
                                    1
                                )->locale(app()->getLocale())
                                : null;

                            $monthLabel = $monthDate
                                ? $monthDate->translatedFormat('M')
                                : \Illuminate\Support\Str::limit(
                                    $originalMonth,
                                    3,
                                    ''
                                );

                            $monthFullName = $monthDate
                                ? $monthDate->translatedFormat('F')
                                : $originalMonth;
                        @endphp

                        <div class="chart-column">

                            <span class="chart-total">
                                {{ $item['total'] }}
                            </span>

                            <div class="chart-bar-area">

                                <div
                                    class="chart-bar"
                                    style="height: {{ $barHeight }}%"
                                    title="{{ $monthFullName }}: {{ __('admin.chart_articles_count', ['count' => $item['total']]) }}"
                                ></div>

                            </div>

                            <span class="chart-month">
                                {{ $monthLabel }}
                            </span>

                        </div>

                    @endforeach

                </div>
            </div>

            <p class="admin-info mt-3 mb-0">
                {{ __('admin.chart_description') }}
            </p>

        </div>

    </div>
</section>

<div
    class="modal fade"
    id="editAdminModal"
    tabindex="-1"
    aria-labelledby="editAdminTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">

            <div class="modal-header">

                <h2
                    class="modal-title h5 fw-bold"
                    id="editAdminTitle"
                >
                    {{ __('admin.edit_admin_profile') }}
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="{{ __('admin.close') }}"
                ></button>

            </div>

            <form
                action="{{ route('admin.profile.update') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="modal-body p-4">

                    <div class="mb-3">

                        <label
                            for="admin-name"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.full_name') }}
                        </label>

                        <input
                            type="text"
                            id="admin-name"
                            name="name"
                            class="form-control"
                            value="{{ old('name', auth()->user()->name) }}"
                            maxlength="255"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            for="admin-email"
                            class="form-label fw-semibold"
                        >
                            {{ __('admin.email_address') }}
                        </label>

                        <input
                            type="email"
                            id="admin-email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', auth()->user()->email) }}"
                            maxlength="255"
                            required
                        >

                    </div>

                    <p class="text-muted small mb-0">
                        {{ __('admin.profile_update_note') }}
                    </p>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        {{ __('admin.cancel') }}
                    </button>

                    <button
                        type="submit"
                        class="btn btn-aksi"
                    >
                        {{ __('admin.save_changes') }}
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>

@endsection
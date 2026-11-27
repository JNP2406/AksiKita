@extends('layouts.app')

@section('title', __('auth_page.page_title'))

@push('styles')
<style>
    .auth-section {
        padding: 65px 0 90px;
        background: linear-gradient(135deg, #fff5f5, #ffffff);
    }

    .auth-card {
        max-width: 600px;
        margin: auto;
        border: 1px solid #eeeeee;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .auth-header {
        text-align: center;
        padding: 35px 35px 15px;
    }

    .auth-header h1 {
        font-weight: 800;
        font-size: 2rem;
    }

    .auth-tabs {
        padding: 0 35px;
        border-bottom: 1px solid #eeeeee;
    }

    .auth-tabs .nav-link {
        width: 100%;
        color: #666666;
        border: none;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        padding: 15px;
        font-weight: 700;
    }

    .auth-tabs .nav-link.active {
        color: #c62828;
        border-bottom-color: #c62828;
        background: transparent;
    }

    .auth-body {
        padding: 35px;
    }

    .auth-body .form-label {
        font-weight: 600;
        margin-bottom: 8px;
    }

    .auth-body .form-control,
    .auth-body .form-select {
        padding: 12px 15px;
        border-radius: 9px;
    }

    .auth-body .form-control:focus,
    .auth-body .form-select:focus {
        border-color: #c62828;
        box-shadow: 0 0 0 0.2rem rgba(198, 40, 40, 0.1);
    }

    .role-option {
        border: 2px solid #e5e5e5;
        border-radius: 12px;
        padding: 17px;
        cursor: pointer;
        height: 100%;
        transition: 0.2s;
    }

    .role-option:has(input:checked) {
        border-color: #c62828;
        background: #fff5f5;
    }

    .role-option:hover {
        border-color: #c62828;
    }

    .role-option input {
        accent-color: #c62828;
    }

    .form-help {
        font-size: 0.85rem;
        color: #777777;
    }

    @media (max-width: 576px) {
        .auth-section {
            padding: 30px 12px 60px;
        }

        .auth-header,
        .auth-body {
            padding-left: 23px;
            padding-right: 23px;
        }

        .auth-tabs {
            padding: 0 23px;
        }
    }
</style>
@endpush

@section('content')

@php
    $activeTab = old('form_type') === 'register'
        ? 'register'
        : 'login';

    $selectedRole = old('role', 'volunteer');
@endphp

<section class="auth-section">
    <div class="container">

        <div class="auth-card">

            <div class="auth-header">
                <h1>
                    {{ __('auth_page.welcome') }}
                    <span class="text-aksi">AksiKita</span>
                </h1>

                <p class="text-muted mb-0">
                    {{ __('auth_page.subtitle') }}
                </p>
            </div>

            <ul class="nav nav-tabs auth-tabs" role="tablist">

                <li class="nav-item w-50" role="presentation">
                    <button
                        class="nav-link {{ $activeTab === 'login' ? 'active' : '' }}"
                        id="login-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#login-panel"
                        type="button"
                        role="tab"
                        aria-controls="login-panel"
                        aria-selected="{{ $activeTab === 'login' ? 'true' : 'false' }}"
                    >
                        {{ __('auth_page.login_tab') }}
                    </button>
                </li>

                <li class="nav-item w-50" role="presentation">
                    <button
                        class="nav-link {{ $activeTab === 'register' ? 'active' : '' }}"
                        id="register-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#register-panel"
                        type="button"
                        role="tab"
                        aria-controls="register-panel"
                        aria-selected="{{ $activeTab === 'register' ? 'true' : 'false' }}"
                    >
                        {{ __('auth_page.register_tab') }}
                    </button>
                </li>

            </ul>

            <div class="auth-body">
                <div class="tab-content">

                    <div
                        class="tab-pane fade {{ $activeTab === 'login' ? 'show active' : '' }}"
                        id="login-panel"
                        role="tabpanel"
                        aria-labelledby="login-tab"
                    >

                        <h4 class="fw-bold mb-2">
                            {{ __('auth_page.login_title') }}
                        </h4>

                        <p class="text-muted mb-4">
                            {{ __('auth_page.login_description') }}
                        </p>

                        <form
                            action="{{ route('login.submit') }}"
                            method="POST"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="form_type"
                                value="login"
                            >

                            <div class="mb-3">

                                <label
                                    for="login-email"
                                    class="form-label"
                                >
                                    {{ __('auth_page.email') }}
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="login-email"
                                    name="email"
                                    value="{{ $activeTab === 'login' ? old('email') : '' }}"
                                    placeholder="name@example.com"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            <div class="mb-4">

                                <label
                                    for="login-password"
                                    class="form-label"
                                >
                                    {{ __('auth_page.password') }}
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="login-password"
                                    name="password"
                                    placeholder="{{ __('auth_page.password_placeholder') }}"
                                    autocomplete="current-password"
                                    required
                                >

                            </div>

                            <button
                                type="submit"
                                class="btn btn-aksi w-100 py-3"
                            >
                                {{ __('auth_page.login_button') }}
                            </button>

                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            {{ __('auth_page.no_account') }}

                            <a
                                href="#register-panel"
                                class="text-aksi fw-bold text-decoration-none"
                                id="open-register"
                            >
                                {{ __('auth_page.register_here') }}
                            </a>
                        </p>

                    </div>

                    <div
                        class="tab-pane fade {{ $activeTab === 'register' ? 'show active' : '' }}"
                        id="register-panel"
                        role="tabpanel"
                        aria-labelledby="register-tab"
                    >

                        <h4 class="fw-bold mb-2">
                            {{ __('auth_page.register_title') }}
                        </h4>

                        <p class="text-muted mb-4">
                            {{ __('auth_page.register_description') }}
                        </p>

                        <form
                            action="{{ route('register') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="form_type"
                                value="register"
                            >

                            <label class="form-label mb-3">
                                {{ __('auth_page.register_as') }}
                            </label>

                            <div class="row g-3 mb-4">

                                <div class="col-sm-6">

                                    <label class="role-option d-block">

                                        <input
                                            type="radio"
                                            name="role"
                                            value="volunteer"
                                            class="form-check-input me-2"
                                            {{ $selectedRole === 'volunteer' ? 'checked' : '' }}
                                        >

                                        <span class="fw-bold">
                                            {{ __('auth_page.volunteer') }}
                                        </span>

                                        <span class="d-block form-help mt-2">
                                            {{ __('auth_page.volunteer_description') }}
                                        </span>

                                    </label>

                                </div>

                                <div class="col-sm-6">

                                    <label class="role-option d-block">

                                        <input
                                            type="radio"
                                            name="role"
                                            value="organization"
                                            class="form-check-input me-2"
                                            {{ $selectedRole === 'organization' ? 'checked' : '' }}
                                        >

                                        <span class="fw-bold">
                                            {{ __('auth_page.organization') }}
                                        </span>

                                        <span class="d-block form-help mt-2">
                                            {{ __('auth_page.organization_description') }}
                                        </span>

                                    </label>

                                </div>

                            </div>

                            <div
                                class="mb-3 {{ $selectedRole === 'organization' ? 'd-none' : '' }}"
                                id="volunteer-name-field"
                            >

                                <label
                                    for="register-name"
                                    class="form-label"
                                >
                                    {{ __('auth_page.full_name') }}
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="register-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="{{ __('auth_page.full_name_placeholder') }}"
                                    maxlength="255"
                                    autocomplete="name"
                                    @required($selectedRole === 'volunteer')
                                    @disabled($selectedRole === 'organization')
                                >

                            </div>

                            <div class="mb-3">

                                <label
                                    for="register-email"
                                    class="form-label"
                                >
                                    {{ __('auth_page.email') }}
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="register-email"
                                    name="email"
                                    value="{{ $activeTab === 'register' ? old('email') : '' }}"
                                    placeholder="name@example.com"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label
                                    for="register-password"
                                    class="form-label"
                                >
                                    {{ __('auth_page.password') }}
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="register-password"
                                    name="password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >

                                <p class="form-help mt-1 mb-0">
                                    {{ __('auth_page.password_help') }}
                                </p>

                            </div>

                            <div class="mb-4">

                                <label
                                    for="register-password-confirm"
                                    class="form-label"
                                >
                                    {{ __('auth_page.confirm_password') }}
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="register-password-confirm"
                                    name="password_confirmation"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >

                            </div>

                            <div
                                id="organization-fields"
                                class="{{ $selectedRole === 'organization' ? '' : 'd-none' }}"
                            >

                                <div class="border-top pt-4 mb-3">

                                    <h5 class="fw-bold">
                                        {{ __('auth_page.organization_information') }}
                                    </h5>

                                    <p class="text-muted small">
                                        {{ __('auth_page.organization_information_description') }}
                                    </p>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="organization-name"
                                        class="form-label"
                                    >
                                        {{ __('auth_page.organization_name') }}
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="organization-name"
                                        name="organization_name"
                                        value="{{ old('organization_name') }}"
                                        placeholder="{{ __('auth_page.organization_name_placeholder') }}"
                                        maxlength="255"
                                        @required($selectedRole === 'organization')
                                        @disabled($selectedRole !== 'organization')
                                    >

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="document-type"
                                        class="form-label"
                                    >
                                        {{ __('auth_page.document_type') }}
                                    </label>

                                    <select
                                        name="document_type"
                                        id="document-type"
                                        class="form-select"
                                        @required($selectedRole === 'organization')
                                        @disabled($selectedRole !== 'organization')
                                    >

                                        <option value="">
                                            {{ __('auth_page.document_type_placeholder') }}
                                        </option>

                                        <option
                                            value="sk"
                                            {{ old('document_type') === 'sk' ? 'selected' : '' }}
                                        >
                                            SK
                                        </option>

                                        <option
                                            value="skt"
                                            {{ old('document_type') === 'skt' ? 'selected' : '' }}
                                        >
                                            SKT
                                        </option>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="document-number"
                                        class="form-label"
                                    >
                                        {{ __('auth_page.document_number') }}
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="document-number"
                                        name="document_number"
                                        value="{{ old('document_number') }}"
                                        maxlength="255"
                                        @required($selectedRole === 'organization')
                                        @disabled($selectedRole !== 'organization')
                                    >

                                </div>

                                <div class="mb-4">

                                    <label
                                        for="document-file"
                                        class="form-label"
                                    >
                                        {{ __('auth_page.upload_document') }}
                                    </label>

                                    <input
                                        type="file"
                                        class="form-control"
                                        id="document-file"
                                        name="document"
                                        accept=".pdf,application/pdf"
                                        @required($selectedRole === 'organization')
                                        @disabled($selectedRole !== 'organization')
                                    >

                                    <p class="form-help mt-2 mb-0">
                                        {{ __('auth_page.document_help') }}
                                    </p>

                                </div>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-aksi w-100 py-3"
                            >
                                {{ __('auth_page.create_account') }}
                            </button>

                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            {{ __('auth_page.already_account') }}

                            <a
                                href="#login-panel"
                                class="text-aksi fw-bold text-decoration-none"
                                id="open-login"
                            >
                                {{ __('auth_page.login_here') }}
                            </a>
                        </p>

                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const organizationFields = document.getElementById('organization-fields');
        const volunteerNameField = document.getElementById('volunteer-name-field');
        const volunteerNameInput = document.getElementById('register-name');

        const organizationInputs = [
            document.getElementById('organization-name'),
            document.getElementById('document-type'),
            document.getElementById('document-number'),
            document.getElementById('document-file')
        ];

        function updateRoleFields() {
            const selected = document.querySelector('input[name="role"]:checked');
            const isOrganization = selected && selected.value === 'organization';

            organizationFields.classList.toggle('d-none', !isOrganization);
            volunteerNameField.classList.toggle('d-none', isOrganization);

            volunteerNameInput.required = !isOrganization;
            volunteerNameInput.disabled = isOrganization;

            organizationInputs.forEach(function (input) {
                input.required = isOrganization;
                input.disabled = !isOrganization;
            });
        }

        roleInputs.forEach(function (input) {
            input.addEventListener('change', updateRoleFields);
        });

        updateRoleFields();

        document.getElementById('open-register').addEventListener('click', function (event) {
            event.preventDefault();

            bootstrap.Tab.getOrCreateInstance(
                document.getElementById('register-tab')
            ).show();
        });

        document.getElementById('open-login').addEventListener('click', function (event) {
            event.preventDefault();

            bootstrap.Tab.getOrCreateInstance(
                document.getElementById('login-tab')
            ).show();
        });
    });
</script>
@endpush
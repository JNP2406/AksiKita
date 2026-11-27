@php
    $isEdit = isset($report);
@endphp

<div class="row g-4">

    <div class="col-12">
        <label for="title" class="form-label fw-semibold">
            {{ __('organization.report_title_label') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            id="title"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $isEdit ? $report->title : '') }}"
            placeholder="{{ __('organization.report_title_placeholder') }}"
            maxlength="255"
            required
        >

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="content" class="form-label fw-semibold">
            {{ __('organization.report_content') }}
            <span class="text-danger">*</span>
        </label>

        <textarea
            id="content"
            name="content"
            class="form-control @error('content') is-invalid @enderror"
            rows="10"
            placeholder="{{ __('organization.report_content_placeholder') }}"
            required
        >{{ old('content', $isEdit ? $report->content : '') }}</textarea>

        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="form-text">
            {{ __('organization.report_content_help') }}
        </div>
    </div>

    <div class="col-12">
        <label for="outcomes" class="form-label fw-semibold">
            {{ __('organization.report_outcomes_optional') }}
        </label>

        <textarea
            id="outcomes"
            name="outcomes"
            class="form-control @error('outcomes') is-invalid @enderror"
            rows="5"
            placeholder="{{ __('organization.report_outcomes_placeholder') }}"
        >{{ old('outcomes', $isEdit ? $report->outcomes : '') }}</textarea>

        @error('outcomes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="form-text">
            {{ __('organization.report_outcomes_help') }}
        </div>
    </div>

    <div class="col-12">
        <label for="documentation_photo" class="form-label fw-semibold">
            {{ __('organization.documentation_photo_optional') }}
        </label>

        @if($isEdit && $report->documentation_photo)
            <div class="mb-3">
                <img
                    src="{{ asset('storage/' . $report->documentation_photo) }}"
                    alt="{{ __('organization.documentation_photo_alt', ['title' => $report->title]) }}"
                    class="img-fluid rounded-3 border"
                    style="max-height: 260px; object-fit: cover;"
                >

                <p class="text-muted small mt-2 mb-0">
                    {{ __('organization.current_documentation_photo') }}
                </p>
            </div>
        @endif

        <input
            type="file"
            id="documentation_photo"
            name="documentation_photo"
            class="form-control @error('documentation_photo') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp"
        >

        @error('documentation_photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <p class="text-muted small mt-2 mb-0">
            {{ __('organization.documentation_photo_help') }}

            @if($isEdit)
                {{ __('organization.keep_documentation_photo') }}
            @endif
        </p>
    </div>

</div>
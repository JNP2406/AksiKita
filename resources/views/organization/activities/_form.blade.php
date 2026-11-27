@php
    $isEdit = isset($activity);
@endphp

<div class="row g-4">

    <div class="col-12">
        <label for="title" class="form-label fw-semibold">
            {{ __('organization.activity_title_label') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            id="title"
            name="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $isEdit ? $activity->title : '') }}"
            placeholder="{{ __('organization.activity_title_placeholder') }}"
            maxlength="255"
            required
        >

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">
            {{ __('organization.description') }}
            <span class="text-danger">*</span>
        </label>

        <textarea
            id="description"
            name="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="5"
            placeholder="{{ __('organization.activity_description_placeholder') }}"
            required
        >{{ old('description', $isEdit ? $activity->description : '') }}</textarea>

        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label fw-semibold">
            {{ __('organization.category_label') }}
            <span class="text-danger">*</span>
        </label>

        @php
            $selectedCategory = old(
                'category',
                $isEdit ? $activity->category : ''
            );

            $categories = [
                'Lingkungan',
                'Sosial',
                'Pendidikan',
                'Kesehatan',
                'Kemanusiaan',
                'Lainnya',
            ];
        @endphp

        <input
            type="text"
            id="category"
            name="category"
            list="activity-categories"
            class="form-control @error('category') is-invalid @enderror"
            value="{{ $selectedCategory }}"
            placeholder="{{ __('organization.category_placeholder') }}"
            maxlength="100"
            required
        >

        <datalist id="activity-categories">
            @foreach($categories as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>

        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="location" class="form-label fw-semibold">
            {{ __('organization.location') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            id="location"
            name="location"
            class="form-control @error('location') is-invalid @enderror"
            value="{{ old('location', $isEdit ? $activity->location : '') }}"
            placeholder="{{ __('organization.activity_location_placeholder') }}"
            maxlength="255"
            required
        >

        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="activity_date" class="form-label fw-semibold">
            {{ __('organization.activity_date') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="date"
            id="activity_date"
            name="activity_date"
            class="form-control @error('activity_date') is-invalid @enderror"
            value="{{ old('activity_date', $isEdit ? $activity->activity_date->format('Y-m-d') : '') }}"
            min="{{ now()->toDateString() }}"
            required
        >

        @error('activity_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="start_time" class="form-label fw-semibold">
            {{ __('organization.start_time') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="time"
            id="start_time"
            name="start_time"
            class="form-control @error('start_time') is-invalid @enderror"
            value="{{ old('start_time', $isEdit ? substr($activity->start_time, 0, 5) : '') }}"
            required
        >

        @error('start_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="end_time" class="form-label fw-semibold">
            {{ __('organization.end_time') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="time"
            id="end_time"
            name="end_time"
            class="form-control @error('end_time') is-invalid @enderror"
            value="{{ old('end_time', $isEdit ? substr($activity->end_time, 0, 5) : '') }}"
            required
        >

        @error('end_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="quota" class="form-label fw-semibold">
            {{ __('organization.volunteer_quota') }}
            <span class="text-danger">*</span>
        </label>

        <input
            type="number"
            id="quota"
            name="quota"
            class="form-control @error('quota') is-invalid @enderror"
            value="{{ old('quota', $isEdit ? $activity->quota : '') }}"
            min="1"
            required
        >

        @error('quota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="minimum_age" class="form-label fw-semibold">
            {{ __('organization.minimum_age_optional') }}
        </label>

        <input
            type="number"
            id="minimum_age"
            name="minimum_age"
            class="form-control @error('minimum_age') is-invalid @enderror"
            value="{{ old('minimum_age', $isEdit ? $activity->minimum_age : '') }}"
            min="1"
            max="120"
            placeholder="{{ __('organization.minimum_age_placeholder') }}"
        >

        @error('minimum_age')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="requirements" class="form-label fw-semibold">
            {{ __('organization.requirements_optional') }}
        </label>

        <textarea
            id="requirements"
            name="requirements"
            class="form-control @error('requirements') is-invalid @enderror"
            rows="4"
            placeholder="{{ __('organization.requirements_placeholder') }}"
        >{{ old('requirements', $isEdit ? $activity->requirements : '') }}</textarea>

        @error('requirements')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold">
            {{ __('organization.activity_image_optional') }}
        </label>

        @if($isEdit && $activity->image)
            <div class="mb-3">
                <img
                    src="{{ asset('storage/' . $activity->image) }}"
                    alt="{{ $activity->title }}"
                    class="img-fluid rounded-3 border"
                    style="max-height: 220px;"
                >

                <p class="text-muted small mt-2 mb-0">
                    {{ __('organization.current_activity_image') }}
                </p>
            </div>
        @endif

        <input
            type="file"
            id="image"
            name="image"
            class="form-control @error('image') is-invalid @enderror"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <p class="text-muted small mt-2 mb-0">
            {{ __('organization.image_format_help') }}

            @if($isEdit)
                {{ __('organization.keep_current_image') }}
            @endif
        </p>

        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>
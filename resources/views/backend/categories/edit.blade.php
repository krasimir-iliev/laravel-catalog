@extends('layouts.backend')

@section('title', __('Categories') . ' - ' . __('Edit Category'))

@section('content')
<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        <li class="breadcrumb-item pl-1">{{ __('Categories') }}</li>
        <li class="breadcrumb-item">
            <a href="{{ route('backend.categories.index') }}">{{ __('List') }}</a>
        </li>
        <li class="breadcrumb-item active pr-1">{{ __('Edit') }}</li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('Edit Category') }}</div>
    </div>

    <div class="card-body">
        <form action="{{ route('backend.categories.update', ['category' => $category->id]) }}" method="post" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}: <span class="text-danger">*</span></label>

                        <input type="text" name="name" value="{{ old('name', $category->name) }}" id="name" @class(['form-control', 'is-invalid' => $errors->has('name')])>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="slug">{{ __('Slug') }}: <span class="text-danger">*</span></label>

                        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" id="slug" @class(['form-control', 'is-invalid' => $errors->has('slug')])>

                        @error('slug')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="parent_id">{{ __('Category') }}:</label>

                        @php
                            $oldCategories = old('parent_id', $category->parent_id);
                        @endphp
                        <select name="parent_id" id="parent_id" @class(['form-control', 'is-invalid' => $errors->has('parent_id')]) data-placeholder="{{ __('Select an option') }}">
                            <option value="">{{ __('Select an option') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($category->id == $oldCategories)>{{ $category->name }}</option>
                            @endforeach
                        </select>

                        @error('parent_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-bottom mb-3"></div>

            <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
@vite('resources/sass/modules/forms.scss')
@endpush

@push('scripts')
@vite('resources/js/modules/forms.js')
<script type="module">
    $('#parent_id').select2({
        allowClear: true,
    });
</script>
@endpush

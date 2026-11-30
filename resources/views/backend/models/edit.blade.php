@extends('layouts.backend')

@section('title', __('Models') . ' - ' . __('Edit Model'))

@section('content')
<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        <li class="breadcrumb-item pl-1">{{ __('Models') }}</li>
        <li class="breadcrumb-item">
            <a href="{{ route('backend.models.index') }}">{{ __('List') }}</a>
        </li>
        <li class="breadcrumb-item active pr-1">{{ __('Edit') }}</li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('Edit Model') }}</div>
    </div>

    <div class="card-body">
        <form action="{{ route('backend.models.update', ['model' => $model->id]) }}" method="post" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}: <span class="text-danger">*</span></label>

                        <input type="text" name="name" value="{{ old('name', $model->name) }}" id="name" @class(['form-control', 'is-invalid' => $errors->has('name')])>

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

                        <input type="text" name="slug" value="{{ old('slug', $model->slug) }}" id="slug" @class(['form-control', 'is-invalid' => $errors->has('slug')])>

                        @error('slug')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="brand_id">{{ __('Brand') }}: <span class="text-danger">*</span></label>

                        @php
                            $oldBrands = old('brand_id', $model->brand_id);
                        @endphp
                        <select name="brand_id" id="brand_id" @class(['form-control', 'is-invalid' => $errors->has('brand_id')]) data-placeholder="{{ __('Select an option') }}">
                            <option value="">{{ __('Select an option') }}</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected($brand->id == $oldBrands)>{{ $brand->name }}</option>
                            @endforeach
                        </select>

                        @error('brand_id')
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
    $('#brand_id').select2();
</script>
@endpush

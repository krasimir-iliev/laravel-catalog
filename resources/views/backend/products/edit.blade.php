@extends('layouts.backend')

@section('title', __('Products') . ' - ' . __('Edit Product'))

@section('content')
<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        <li class="breadcrumb-item pl-1">{{ __('Products') }}</li>
        <li class="breadcrumb-item">
            <a href="{{ route('backend.products.index') }}">{{ __('List') }}</a>
        </li>
        <li class="breadcrumb-item active pr-1">{{ __('Edit') }}</li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('Edit Product') }}</div>
    </div>

    <div class="card-body">
        <form action="{{ route('backend.products.update', ['product' => $product->id]) }}" method="post" enctype="multipart/form-data" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="name">{{ __('Name') }}: <span class="text-danger">*</span></label>

                        <input type="text" name="name" value="{{ old('name', $product->name) }}" id="name" @class(['form-control', 'is-invalid' => $errors->has('name')])>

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

                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" id="slug" @class(['form-control', 'is-invalid' => $errors->has('slug')])>

                        @error('slug')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="category_id">{{ __('Category') }}:</label>

                        @php
                            $oldCategories = old('category_id', $product->category_id);
                        @endphp
                        <select name="category_id" id="category_id" @class(['form-control', 'is-invalid' => $errors->has('category_id')]) data-placeholder="{{ __('Select an option') }}">
                            <option value="">{{ __('Select an option') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($category->id == $oldCategories)>{{ $category->name }}</option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="price">{{ __('Price') }}: <span class="text-danger">*</span></label>

                        <div @class(['input-group', 'is-invalid' => $errors->has('price')])>
                            <input type="text" name="price" value="{{ old('price', $product->price) }}" id="price" @class(['form-control', 'is-invalid' => $errors->has('price')])>

                            <div class="input-group-append">
                                <span class="input-group-text">{{ config('app.currency_symbol') }}</span>
                            </div>
                        </div>

                        @error('price')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="stock">{{ __('Stock') }}: <span class="text-danger">*</span></label>

                        <input type="text" name="stock" value="{{ old('stock', $product->stock) }}" id="stock" @class(['form-control', 'is-invalid' => $errors->has('stock')])>

                        @error('stock')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <label for="models">{{ __('Models') }}:</label>

                        @php
                            $oldModels = old('models', $product->models->pluck('id')->toArray());
                        @endphp
                        <select name="models[]" id="models" @class(['form-control', 'is-invalid' => $errors->has('models') || $errors->has('models.*')]) multiple data-placeholder="{{ __('Select an option') }}">
                            @foreach($models as $model)
                                <option value="{{ $model->id }}" @selected(in_array($model->id, $oldModels))>{{ $model->name }}</option>
                            @endforeach
                        </select>

                        @error('models')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                        @error('models.*')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="images">{{ __('Images') }}:</label>

                        <div id="sortable-container" @class(['card-grid', 'is-invalid' => $errors->has('images') || $errors->has('images.*')])>
                            @foreach($product->images as $image)
                                <div class="card border-0 rounded js-card-draggable">
                                    <img src="{{ asset('storage/' . $image->path) }}" class="card-img w-100 h-100">
                                    <div class="card-img-overlay d-flex align-items-center justify-content-center">
                                        <button type="button" class="btn btn-danger rounded-circle js-remove-card-draggable">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="positions[][existing]" value="{{ $image->id }}">
                                </div>
                            @endforeach
                            <div class="card border-0 rounded order-1">
                                <label class="d-flex align-items-center justify-content-center h-100 mb-0">
                                    <input type="file" name="images[]" id="images" class="d-none" multiple accept=".jpg,.jpeg,.png,.webp">
                                    {{ __('Choose file') }}
                                </label>
                            </div>
                        </div>

                        @error('images')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                        @error('images.*')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="description">{{ __('Description') }}:</label>

                        <textarea name="description" id="description" @class(['form-control', 'is-invalid' => $errors->has('description')])>{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" id="is_active" @class(['form-check-input', 'is-invalid' => $errors->has('is_active')]) @checked(old('is_active', $product->is_active))>

                            <label for="is_active" class="form-check-label">{{ __('Active') }}</label>

                            @error('is_active')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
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
@vite([
    'resources/sass/modules/forms.scss',
    'resources/sass/modules/sortable.scss',
])
@endpush

@push('scripts')
@vite([
    'resources/js/modules/forms.js',
    'resources/js/modules/sortable.js',
])
@include('backend.products.scripts.select2')
@include('backend.products.scripts.sortable')
@endpush

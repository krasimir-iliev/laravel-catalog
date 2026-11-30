@extends('layouts.frontend')

@section('title', __('Products'))

@section('content')
@include('frontend.catalog.partials.breadcrumb')

@if($category || $model)
    @if($pageCategories->isNotEmpty())
        <div class="card shadow-sm">
            <div class="card-header d-flex align-items-center bg-transparent border-transparent">
                <div class="card-title mb-0">{{ __('Categories') }}</div>
            </div>

            <div class="card-body _card-grid product-grid">
                @foreach($pageCategories as $single)
                    @if($brand)
                        <a href="{{ route('frontend.brand.category', ['brand' => $brand->slug, 'model' => $model->slug, 'path' => $single->slug]) }}" class="btn btn-outline-primary">
                            {{ $single->name }}
                        </a>
                    @else
                        <a href="{{ route('frontend.category', ['path' => $single->slug]) }}" class="btn btn-outline-primary">
                            {{ $single->name }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    @if($category)
        <div class="mt-3">
            @include('frontend.catalog.partials.products')
        </div>
    @endif
@elseif ($brand)
    <div class="card shadow-sm">
        <div class="card-header d-flex align-items-center bg-transparent border-transparent">
            <div class="card-title mb-0">{{ __('Models') }}</div>
        </div>

        <div class="card-body _card-grid product-grid">
            @foreach($brand->models as $single)
                <a href="{{ route('frontend.brand.category', ['brand' => $brand->slug, 'model' => $single->slug]) }}" class="btn btn-outline-primary">
                    {{ $single->name }}
                </a>
            @endforeach
        </div>
    </div>
@endif
@endsection

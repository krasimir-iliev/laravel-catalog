@extends('layouts.frontend')

@section('title', $product->name)

@section('description', $product->description)

@if($product->firstImage)
    @section('image', asset('storage/' . $product->firstImage->path))
@endif

@section('content')
@include('frontend.catalog.partials.breadcrumb')
<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0 mr-auto">{{ $product->name }}</div>

        @if($product->stock > 0)
            <div class="font-weight-bold text-nowrap text-primary">
                {{ $product->price }} {{ config('app.currency_symbol') }}
            </div>
        @else
            <span class="badge badge-danger text-nowrap">Out of stock</span>
        @endif
    </div>

    <div class="card-body">
        <div class="card-grid mb-3">
            @forelse($product->images as $image)
                <div class="card border-0 rounded">
                    <a href="{{ asset('storage/' . $image->path) }}" target="_blank" class="h-100" data-fancybox="gallery">
                        <img src="{{ asset('storage/' . $image->path) }}" class="card-img w-100 h-100">
                    </a>
                </div>
            @empty
                <div class="card d-flex align-items-center justify-content-center text-muted">{{ __('No Image') }}</div>
            @endforelse
        </div>

        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a href="#description" class="nav-link active" data-toggle="tab">{{ __('Description') }}</a>
            </li>
            @if($product->models->isNotEmpty())
                <li class="nav-item">
                    <a href="#brand-models" class="nav-link" data-toggle="tab">{{ __('Brand & Models') }}</a>
                </li>
            @endif
        </ul>

        <div class="tab-content border-left border-right border-bottom px-3 py-2">
            <div id="description" class="tab-pane show active">
                @if($product->description)
                    <div style="white-space: pre-line;">{{ $product->description }}</div>
                @else
                    <span>{{ __('No description') }}</span>
                @endif
            </div>
            @if($product->models->isNotEmpty())
                <div id="brand-models" class="tab-pane">
                    <ul class="list-unstyled mb-0">
                        @foreach($product->models as $single)
                            <li>{{ $single->brand->name }} {{ $single->name }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

@if($similarProducts->isNotEmpty())
    <div class="card shadow-sm mt-3">
        <div class="card-header d-flex align-items-center bg-transparent border-transparent">
            <div class="card-title mb-0">{{ __('Similar Products') }}</div>
        </div>
        <div class="card-body">
            <div class="product-grid">
                @foreach($similarProducts as $single)
                    <div class="card">
                        <a href="{{ route('frontend.product', ['product' => $single->slug, 'model' => $model->slug ?? null]) }}" class="text-decoration-none">
                            <img src="{{ asset($single->firstImage ? 'storage/' . $single->firstImage->path : 'storage/defaults/no-image-2.png') }}" alt="{{ $single->name }}" class="card-img-top">
                        </a>
                        <div class="card-header d-flex align-items-center bg-transparent border-transparent">
                            <div class="card-title mb-0 mx-auto">{{ $single->name }}</div>
                        </div>
                        <div class="card-body text-center py-2">
                            @if($single->stock > 0)
                                <p class="card-text font-weight-bold text-primary">{{ $single->price }} {{ config('app.currency_symbol') }}</p>
                            @else
                                <p class="card-text text-muted">{{ __('Not available') }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection

@push('styles')
@vite('resources/sass/modules/fancybox.scss')
@endpush

@push('scripts')
@vite('resources/js/modules/fancybox.js')
<script type="module">
    Fancybox.bind('[data-fancybox]', {
        Carousel: {
            Thumbs: {
                type: 'classic',
            },
        },
    });
</script>
@endpush

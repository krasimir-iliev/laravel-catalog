@extends('layouts.backend')

@section('title', __('Products') . ' - ' . __('View Product'))

@section('content')
<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        <li class="breadcrumb-item pl-1">{{ __('Products') }}</li>
        <li class="breadcrumb-item">
            <a href="{{ route('backend.products.index') }}">{{ __('List') }}</a>
        </li>
        <li class="breadcrumb-item active pr-1">{{ __('View') }}</li>
        @can('update', $product)
            <li class="ml-auto d-flex">
                <a href="{{ route('backend.products.edit', ['product' => $product->id]) }}">{{ __('Edit Product') }}</a>
            </li>
        @endcan
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('View Product') }}</div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered mb-0" style="white-space: nowrap;">
                <tr>
                    <th class="p-2" style="width: 0;">{{ __('Label') }}</th>
                    <th class="p-2">{{ __('Value') }}</th>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Name') }}</td>
                    <td class="text-info p-2">{{ $product->name }}</td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Slug') }}</td>
                    <td class="text-info p-2">{{ $product->slug }}</td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Category') }}</td>
                    <td class="p-2">
                        @if($product->category)
                            <span class="text-info">{{ $product->category->name }}</span>
                        @else
                            <span class="text-muted">{{ __('No category assigned') }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Price') }}</td>
                    <td class="text-info p-2">{{ $product->price }} {{ config('app.currency_symbol') }}</td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Stock') }}</td>
                    <td class="text-info p-2">{{ $product->stock }}</td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Models') }}</td>
                    <td class="text-info p-0">
                        <ul class="list-group list-group-flush">
                            @forelse ($product->models as $model)
                                <li class="list-group-item p-2">{{ $model->name }}</li>
                            @empty
                                <li class="list-group-item p-2 text-muted">{{ __('No models assigned') }}</li>
                            @endforelse
                        </ul>
                    </td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Description') }}</td>
                    <td class="p-2">
                        @if($product->description)
                            <div class="text-info" style="white-space: pre-line;">{{ $product->description }}</div>
                        @else
                            <span class="text-muted">{{ __('No description') }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="p-2">{{ __('Active') }}</td>
                    <td class="text-info p-2">{{ $product->is_active ? __('Yes') : __('No') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('Product Images') }}</div>
    </div>

    <div class="card-body">
        @if($product->images->isNotEmpty())
            <div class="card-grid">
                @foreach($product->images as $image)
                    <div class="card border-0 rounded">
                        <a href="{{ asset('storage/' . $image->path) }}" target="_blank" class="h-100" data-fancybox="gallery">
                            <img src="{{ asset('storage/' . $image->path) }}" class="card-img w-100 h-100">
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted mb-0">{{ __('No images uploaded for this product.') }}</p>
        @endif
    </div>
</div>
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

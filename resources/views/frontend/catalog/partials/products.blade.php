@if($products->isEmpty())
    <div class="text-center my-5">
        <p class="lead text-muted">{{ __('No products available') }}</p>
    </div>
@else
    <div class="product-grid">
        @foreach($products as $single)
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

    <div class="mt-2 mt-md-3">
        {{ $products->links('frontend.catalog.partials.pagination') }}
    </div>
@endif

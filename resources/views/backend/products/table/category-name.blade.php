@if($product->category)
    @if($product->category->trashed())
        <span class="text-danger" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Archived') }}">
            {{ $product->category->name }}
        </span>
    @else
        {{ $product->category->name }}
    @endif
@else
    <span class="text-info">{{ __('No category') }}</span>
@endif

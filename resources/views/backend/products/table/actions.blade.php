<div class="btn-group btn-group-sm" role="group">
    <a href="{{ route('backend.products.show', ['product' => $product->id]) }}" class="btn" data-dt-toggle="tooltip" data-placement="top" title="{{ __('View') }}">
        <i class="fas fa-eye text-info"></i>
    </a>

    @if($product->trashed())
        @can('restore', $product)
            <a href="{{ route('backend.products.restore', ['product' => $product->id]) }}" class="btn dt-bt-restore" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Restore') }}">
                <i class="fas fa-trash-restore text-success"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash-restore text-muted"></i>
            </a>
        @endcan

        @can('forceDelete', $product)
            <a href="{{ route('backend.products.forceDelete', ['product' => $product->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Force delete') }}">
                <i class="fas fa-trash text-danger"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @else
        @can('update', $product)
            <a href="{{ route('backend.products.edit', ['product' => $product->id]) }}" class="btn" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Edit') }}">
                <i class="fas fa-edit text-primary"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-edit text-muted"></i>
            </a>
        @endcan

        @can('delete', $product)
            <a href="{{ route('backend.products.destroy', ['product' => $product->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Delete') }}">
                <i class="fas fa-trash text-warning"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @endif
</div>

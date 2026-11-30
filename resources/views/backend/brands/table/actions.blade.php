<div class="btn-group btn-group-sm" role="group">
    @if($brand->trashed())
        @can('restore', $brand)
            <a href="{{ route('backend.brands.restore', ['brand' => $brand->id]) }}" class="btn dt-bt-restore" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Restore') }}">
                <i class="fas fa-trash-restore text-success"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash-restore text-muted"></i>
            </a>
        @endcan

        @can('forceDelete', $brand)
            <a href="{{ route('backend.brands.forceDelete', ['brand' => $brand->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Force delete') }}">
                <i class="fas fa-trash text-danger"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @else
        @can('update', $brand)
            <a href="{{ route('backend.brands.edit', ['brand' => $brand->id]) }}" class="btn" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Edit') }}">
                <i class="fas fa-edit text-primary"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-edit text-muted"></i>
            </a>
        @endcan

        @can('delete', $brand)
            <a href="{{ route('backend.brands.destroy', ['brand' => $brand->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Delete') }}">
                <i class="fas fa-trash text-warning"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @endif
</div>

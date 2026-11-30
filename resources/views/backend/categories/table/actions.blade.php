<div class="btn-group btn-group-sm" role="group">
    @if($category->trashed())
        @can('restore', $category)
            <a href="{{ route('backend.categories.restore', ['category' => $category->id]) }}" class="btn dt-bt-restore" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Restore') }}">
                <i class="fas fa-trash-restore text-success"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash-restore text-muted"></i>
            </a>
        @endcan

        @can('forceDelete', $category)
            <a href="{{ route('backend.categories.forceDelete', ['category' => $category->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Force delete') }}">
                <i class="fas fa-trash text-danger"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @else
        @can('update', $category)
            <a href="{{ route('backend.categories.edit', ['category' => $category->id]) }}" class="btn" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Edit') }}">
                <i class="fas fa-edit text-primary"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-edit text-muted"></i>
            </a>
        @endcan

        @can('delete', $category)
            <a href="{{ route('backend.categories.destroy', ['category' => $category->id]) }}" class="btn dt-bt-delete" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Delete') }}">
                <i class="fas fa-trash text-warning"></i>
            </a>
        @else
            <a href="#" class="btn disabled">
                <i class="fas fa-trash text-muted"></i>
            </a>
        @endcan
    @endif
</div>

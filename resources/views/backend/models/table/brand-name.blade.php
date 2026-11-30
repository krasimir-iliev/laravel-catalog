@if($model->brand->trashed())
    <span class="text-danger" data-dt-toggle="tooltip" data-placement="top" title="{{ __('Archived') }}">
        {{ $model->brand->name }}
    </span>
@else
    {{ $model->brand->name }}
@endif

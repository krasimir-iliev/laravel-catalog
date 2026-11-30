@extends('layouts.backend')

@section('title', __('Products') . ' - ' . __('List Products'))

@section('content')
<nav>
    <ol class="breadcrumb border bg-white shadow-sm">
        <li class="breadcrumb-item pl-1">{{ __('Products') }}</li>
        <li class="breadcrumb-item active">{{ __('List') }}</li>
        <li class="ml-auto d-flex">
            <a href="{{ route('backend.products.create') }}">{{ __('Create Product') }}</a>
        </li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header d-flex align-items-center bg-transparent border-transparent">
        <div class="card-title mb-0">{{ __('List Products') }}</div>

        <div class="btn-group btn-group-sm flex-shrink-0 ml-auto" role="group">
            <button type="button" class="btn pl-2 pr-0 py-0" data-dt-toggle="tooltip" data-placement="left" title="{{ __('Filters') }}" data-toggle="collapse" data-target="#productsTableFilters">
                <i class="fas fa-filter text-primary"></i>
            </button>
        </div>
    </div>

    <div class="card-body">
        <div id="productsTableFilters" class="collapse">
            <div class="row">
                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <select name="trashed" id="trashed" class="form-control products-table-filters">
                            <option value="0">{{ __('All Products') }}</option>
                            <option value="1">{{ __('Deleted Products') }}</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <div id="container_start_date" class="input-group has-clear">
                            <input type="text" name="start_date" id="start_date" class="form-control products-table-filters bg-white" placeholder="{{ __('Start date') }}" readonly>

                            <div class="input-group-append">
                                <button type="button" class="btn btn-clear">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-4">
                    <div class="form-group">
                        <div id="container_end_date" class="input-group has-clear">
                            <input type="text" name="end_date" id="end_date" class="form-control products-table-filters bg-white" placeholder="{{ __('End date') }}" readonly>

                            <div class="input-group-append">
                                <button type="button" class="btn btn-clear">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <table id="products-table" class="table table-bordered" width="100%">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Slug') }}</th>
                    <th>{{ __('Category') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Stock') }}</th>
                    <th>{{ __('Active') }}</th>
                    <th>{{ __('Created') }}</th>
                    <th>{{ __('Updated') }}</th>
                    <th>{{ __('Deleted') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('styles')
@vite([
    'resources/sass/modules/datatables.scss',
    'resources/sass/modules/forms.scss',
])
@endpush

@push('scripts')
@vite([
    'resources/js/modules/datatables.js',
    'resources/js/modules/forms.js',
])
@include('scripts.bootstrap-datepicker-range')
@include('scripts.datatables')
<script type="module">
    var inputTrashed = $('#trashed');
    var productsTableFilters = $('.products-table-filters');
    var productsTable = $('#products-table').DataTable({
        responsive: true,
        serverSide: true,
        processing: true,
        order: [[0, 'desc']],
        ajax: {
            url: "{{ route('backend.products.index') }}",
            data: function(data) {
                productsTableFilters.each(function() {
                    data[this.name] = this.value;
                });
            },
        },
        drawCallback: function() {
            var trashed = parseInt(inputTrashed.val());

            productsTable.column('updated_at:name').visible(!trashed, false);
            productsTable.column('deleted_at:name').visible(trashed, false);

            productsTable.columns.adjust();
        },
        columns: [
            { data: 'id', name: 'id', searchable: false },
            { data: 'name', name: 'name' },
            { data: 'slug', name: 'slug' },
            { data: 'category.name', name: 'category.name' },
            { data: 'price', name: 'price' },
            { data: 'stock', name: 'stock' },
            { data: 'is_active', name: 'is_active' },
            { data: 'created_at', name: 'created_at' },
            { data: 'updated_at', name: 'updated_at' },
            { data: 'deleted_at', name: 'deleted_at', visible: false },
            { data: 'actions', name: 'actions', searchable: false, orderable: false, className: 'py-2' },
        ],
    });

    productsTableFilters.on('change', function() {
        productsTable.draw();
    });

    inputTrashed.select2();

    $('body').tooltip({
        selector: '[data-dt-toggle="tooltip"]',
        trigger: 'hover',
    });
</script>
@endpush

@extends('layouts.frontend')

@section('title', __('Products'))

@section('content')
@include('frontend.catalog.partials.breadcrumb')
@include('frontend.catalog.partials.products')
@endsection

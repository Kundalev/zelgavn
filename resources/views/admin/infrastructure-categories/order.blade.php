@extends('admin.partials.entity.order', ['section' => 'pages', 'route' => 'pages', 'items' => $infrastructureCategories])

@section('order')
    @include('admin.partials.components.order.index', ['route' => 'pages', 'items' => $infrastructureCategories, 'title' => 'title', 'childrenKey' => null])
@endsection

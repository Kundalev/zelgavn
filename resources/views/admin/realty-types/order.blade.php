@extends('admin.partials.entity.order', ['section' => 'pages', 'route' => 'pages', 'items' => $realtyTypes])

@section('order')
    @include('admin.partials.components.order.index', ['route' => 'pages', 'items' => $realtyTypes, 'title' => 'title', 'childrenKey' => null])
@endsection

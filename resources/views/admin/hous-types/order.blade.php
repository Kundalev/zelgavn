@extends('admin.partials.entity.order', ['section' => 'pages', 'route' => 'pages', 'items' => $housTypes])

@section('order')
    @include('admin.partials.components.order.index', ['route' => 'pages', 'items' => $housTypes, 'title' => 'title', 'childrenKey' => null])
@endsection

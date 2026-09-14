@extends('admin.partials.entity.order', ['section' => 'pages', 'route' => 'pages', 'items' => $homeSliders])

@section('order')
    @include('admin.partials.components.order.index', ['route' => 'pages', 'items' => $homeSliders, 'title' => 'custom_attributes.title', 'childrenKey' => null])
@endsection

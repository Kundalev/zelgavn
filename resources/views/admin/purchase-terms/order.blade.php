@extends('admin.partials.entity.order', ['section' => 'pages', 'route' => 'pages', 'items' => $purchaseTerms])

@section('order')
    @include('admin.partials.components.order.index', ['route' => 'pages', 'items' => $purchaseTerms, 'title' => 'title', 'childrenKey' => null])
@endsection

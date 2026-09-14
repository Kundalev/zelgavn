@extends('index.root')

@section('pageTitle', 'Фасад')

@section('content')
    <section class="genplan-list">
        <div class="container">
            @include('index.gen-plan.components.houses-top', [
                 'title' => $schema->title,
            ])
        </div>
        <div class="house-fasad">
            @include('index.gen-plan.facade.facade-map')
        </div>
    </section>
@endsection

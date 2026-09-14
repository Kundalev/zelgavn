@extends('index.root')

@section('pageTitle', 'Фасад')

@section('content')
    <section class="house-fasad">
        <div class="top-wrapper">
            <div class="container">
                @include('index.gen-plan.components.houses-top', [
                     'title' => $schema->title,
                ])
            </div>
        </div>
        <div class="floor-container">
            @include('index.gen-plan.facade.facade-map')
        </div>
    </section>
@endsection

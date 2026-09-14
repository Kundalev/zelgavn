@extends('index.root')

@section('pageTitle', $genPlanObject->title)

@section('content')
    <div class="single-wrapper">
        <section class="single">
            <div class="container">
                @include('index.gen-plan.components.breadcrumbs', [
                    'model' => $genPlanObject,
                ])
                <div class="single__inner">
                    <div class="single__slider">
                        @foreach($genPlanObject->images as $image)
                            <a data-fancybox="single" href="{{ optional($image)->getUrl('big') }}" tabindex="0">
                                <img src="{{ optional($image)->getUrl('object') }}" alt="">
                            </a>
                        @endforeach
                    </div>
                    <div class="single__characteristic">
                        <div class="single__address">
                            {{ $genPlanObject->title }}
                        </div>
                        <table class="single__table">
                            @foreach($genPlanObject->custom_attributes->specifications as $name => $value)
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ $value }}</td>
                                </tr>
                            @endforeach
                        </table>
                        <a href="#" data-toggle="modal" data-target="#modal-call" class="btn-green">
                            Узнать стоимость
                        </a>
                    </div>
                </div>
            </div>
        </section>
        @foreach($genPlanObject->schemas as $schema)
            <section class="floor-plan floor-plan_reverse">
                <div class="container">
                    <h2 class="title">
                        {{ $schema->custom_attributes->title }}
                    </h2>
                    <div class="floor-plan__inner">
                        <div class="floor-plan__img">
                            <a data-fancybox="cottage" href="{{ optional($schema->image)->getUrl('big') }}" tabindex="0">
                                <img src="{{ optional($schema->image)->getUrl('object-schema') }}" alt="">
                            </a>
                        </div>
                        <div class="floor-plan__square">
                            <table class="floor-plan__table">
                                <thead>
                                <tr>
                                    <td>Наименование</td>
                                    <td>кв.м</td>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($schema->custom_attributes->square_items as $name => $value)
                                    <tr>
                                        <td>{{ $name }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>{{ $schema->custom_attributes->full_square_name }}</td>
                                    <td>{{ $schema->custom_attributes->full_square_value }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
    </div>
@endsection

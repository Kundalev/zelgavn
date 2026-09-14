@extends('index.root')

@section('pageTitle', 'Фасад')

@section('body-class', 'no360')
    

@section('content')
    <section class="genplan-list">
        <div class="container">
            @include('index.gen-plan.components.houses-top', [
                 'title' => $schema->title,
            ])
        </div>
        <div class="container" style="display: none;">
            <div class="custom-tooltip-house custom-tooltip-house_no-border">
                <img src="" class="custom-tooltip-house__logo">
                <span class="custom-tooltip-house__title">Мила</span>
                <div class="custom-tooltip-house__content">
                    <div class="custom-tooltip-house__row">
                        <span class="custom-tooltip-house__row-title">Адрес:</span>
                        <span class="custom-tooltip-house__row-text">ул. Леонардо Да Винчи, 2/471</span>
                    </div>
                    <div class="custom-tooltip-house__row">
                        <span class="custom-tooltip-house__row-title">Сегодня:</span>
                        <span class="custom-tooltip-house__row-text">09.00-21.00</span>
                    </div>
                    <div class="custom-tooltip-house__row">
                        <span class="custom-tooltip-house__row-title">Телефон:</span>
                        <span class="custom-tooltip-house__row-text">
                            <a href="#" class="custom-tooltip-house__row-text-link">+375 33 373 00 88 (МТС)</a>
                            <br/>
                            <a href="#" class="custom-tooltip-house__row-text-link">+375 29 373 00 88 (А1)</a>
                        </span>
                    </div>
                </div>
                <a href="#" class="btn-green custom-tooltip-house__btn-big">Перейти на сайт</a>
            </div>
        </div>

       
        <div class="house-fasad">
            <div class="map-top">
                @if(!$realtyTypes->isEmpty())
                    <div class="container-fluid">
                        <div class="genplan-filters">
                            <div class="row genplan-filters__row">
                                <div class="col genplan-filters__col">
                                    <label class="btn-gray btn-md btn-full-w btn-label" for="filters_all">
                                        <input class="btn-label__input" type="checkbox" id="filters_all" name="genplan-filters" checked>
                                        <span class="btn-label__content">
                                            <img src="/img/check-sm.svg" class="btn-label__icon" />
                                            <span>Все в продаже</span>
                                        </span>
                                    </label>
                                </div>
                                @foreach($realtyTypes as $realtyType)
                                    <div class="col genplan-filters__col">
                                        <label class="btn-gray btn-md btn-full-w btn-label" for="gen_r_{{ $realtyType->id }}">
                                            <input class="btn-label__input" type="checkbox" id="gen_r_{{ $realtyType->id }}" data-filter-id="{{ $realtyType->id }}" name="genplan_filters" checked>
                                            <span class="btn-label__content">
                                                <img src="/img/check-sm.svg" class="btn-label__icon" />
                                                <span>{{ $realtyType->title }}</span>
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
             @if($infrastructureTypes)
{{--                <div class="filter-places _inactive" id="places_container">--}}
                <div class="filter-places" id="places_container">
                    <div class="filter-places__col-l">
                        <label class="label-toggle filter-places__label-toggle" for="places" name="places_types[]">
                            <input class="label-toggle__input" type="checkbox" id="places" checked>
                            <span class="label-toggle__content">
                                <span>Инфраструктура</span>
                                <span class="label-toggle__circle-wrap"></span>
                            </span>
                        </label>
                    </div>
                    <div class="filter-places__col-r">
                        <div class="radio-btns-list" data-places-filter="true">
                            <label for="places_all" class="custom-radio custom-radio_green radio-btns-list__item">
                                <input class="custom-radio__input" type="checkbox" id="places_all" name="places_types[]" value="0" data-trigger-click="true">
                                <span class="custom-radio__title">
                                    Все
                                </span>
                            </label>
                            @foreach($infrastructureTypes as $key => $infrastructureTitle)
                                <label for="places_{{ $key }}" class="custom-radio custom-radio_green radio-btns-list__item">
                                    <input class="custom-radio__input" type="checkbox" id="places_{{ $key }}" name="places_types[]" >
                                    <span class="custom-radio__title">
                                        <span class="custom-radio__icon-wrap">
                                            <img src="/img/places_{{ $key }}.svg">
                                        </span>
                                        <span>{{ $infrastructureTitle }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif            
            @include('index.gen-plan.facade.facade-map')
        </div>
    </section>
    @if(!$realtyTypes->isEmpty())
        <style>
            @foreach($realtyTypes as $realtyType)
                @if($realtyType->custom_attributes->genplan_polygon_bg)
                    .house-fasad .map .polygon-{{ $realtyType->id }}.active,
                    .house-fasad .map .polygon-{{ $realtyType->id }}.filter-act {
                      fill: {{ $realtyType->custom_attributes->genplan_polygon_bg }}80;
                      stroke: {{ $realtyType->custom_attributes->genplan_polygon_bg }};
                    }
                    .house-fasad .map .polygon-{{ $realtyType->id }}:hover {
                       fill: {{ $realtyType->custom_attributes->genplan_polygon_bg }}c2;
                      stroke: {{ $realtyType->custom_attributes->genplan_polygon_bg }};
                    }
                @endif
            @endforeach
        </style>
    @endif
@endsection

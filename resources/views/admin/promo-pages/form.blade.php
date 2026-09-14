{{-- resources/views/admin/promo-pages/form.blade.php --}}
@php($model = $promoPage)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'Описания', 'Слайдер'])
            
            {{-- ТАБ 0: Основные --}}
            @slot('tab0')
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('title') }}
                    </div>
                    <div class="col">
                        {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>2-комнатная квартира</label>
                            <select name="apartment_2_room" class="form-control">
                                <option value="">-- Выберите квартиру --</option>
                                @foreach($apartments2Room as $apartment)
                                    <option value="{{ $apartment['id'] }}" 
                                        {{ $selected2Room == $apartment['id'] ? 'selected' : '' }}>
                                        {{ $apartment['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>3-комнатная квартира</label>
                            <select name="apartment_3_room" class="form-control">
                                <option value="">-- Выберите квартиру --</option>
                                @foreach($apartments3Room as $apartment)
                                    <option value="{{ $apartment['id'] }}" 
                                        {{ $selected3Room == $apartment['id'] ? 'selected' : '' }}>
                                        {{ $apartment['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>4-комнатная квартира</label>
                            <select name="apartment_4_room" class="form-control">
                                <option value="">-- Выберите квартиру --</option>
                                @foreach($apartments4Room as $apartment)
                                    <option value="{{ $apartment['id'] }}" 
                                        {{ $selected4Room == $apartment['id'] ? 'selected' : '' }}>
                                        {{ $apartment['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Таунхаус</label>
                            <select name="apartment_townhouse" class="form-control">
                                <option value="">-- Выберите квартиру --</option>
                                @foreach($apartmentsTownhouse as $apartment)
                                    <option value="{{ $apartment['id'] }}" 
                                        {{ $selectedTownhouse == $apartment['id'] ? 'selected' : '' }}>
                                        {{ $apartment['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminBoolean('is_active', $model->is_active, null, 'Активна') }}
                    </div>
                </div>
            @endslot
            
            {{-- ТАБ 1: Описания --}}
            @slot('tab1')
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            {{ Form::adminWysiwyg('description_2_room', $model->description_2_room, [], 'Описание для 2-комнатной') }}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            {{ Form::adminWysiwyg('description_3_room', $model->description_3_room, [], 'Описание для 3-комнатной') }}
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            {{ Form::adminWysiwyg('description_4_room', $model->description_4_room, [], 'Описание для 4-комнатной') }}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            {{ Form::adminWysiwyg('description_townhouse', $model->description_townhouse, [], 'Описание для таунхауса') }}
                        </div>
                    </div>
                </div>
            @endslot
            
            {{-- ТАБ 2: Слайдер --}}
            @slot('tab2')
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->sliderImages, true, 'slider', '', 'Изображения для слайдера') }}
                    </div>
                </div>
            @endslot
            
        @endcomponent
    </div>
@endsection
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
                    <div class="col-12">
                        <div class="form-group">
                            <label for="hero_title">Заголовок на странице подборки</label>
                            <textarea id="hero_title" name="hero_title" class="form-control" rows="2" maxlength="1000" required>{{ old('hero_title', $model->hero_title) }}</textarea>
                            <small class="form-text text-muted">Первая строка — белая, строки после переноса — бежевые. HTML не нужен.</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label for="hero_subtitle">Подзаголовок на странице подборки</label>
                            <textarea id="hero_subtitle" name="hero_subtitle" class="form-control" rows="3" maxlength="3000" required>{{ old('hero_subtitle', $model->hero_subtitle) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach($selectionSlots as $index => $slot)
                        @php($selectedKey = old('selections.'.$index, $slot['key']))
                        <div class="col-6">
                            <div class="form-group">
                                <label for="promo_selection_{{ $index }}">Объект {{ $index + 1 }}</label>
                                @include('admin.promo-pages.object_select')
                            </div>
                        </div>
                    @endforeach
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
                    @foreach($selectionSlots as $index => $slot)
                        <div class="col-6">
                            <div class="form-group">
                                {{ Form::adminWysiwyg('slot_descriptions['.$index.']', old('slot_descriptions.'.$index, $slot['description']), [], 'Описание объекта '.($index + 1)) }}
                            </div>
                        </div>
                    @endforeach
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
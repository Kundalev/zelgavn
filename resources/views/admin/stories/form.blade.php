@php($model = $story)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'SEO'])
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
                    <div class="col">
                        {{ Form::adminText("subtitle", $model->subtitle, [], 'Подзаголовок (от кого история)') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col">
						<div class="form-group js-form__wrapper">
							<label class="form-label js-form__input-label">Тип жилья</label>
							{{ Form::select("house_type_id", $houseTypesList, $model->house_type_id, ['class' => 'form-control js-form__input js-input-selectize']) }}
						</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('content') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->images, false, 'main') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->previews, false, 'preview', null, 'Изображение слева от контента') }}
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->sliderImages, true, 'slider', null, 'Изображение в слайдер') }}
                    </div>
                </div>
            @endslot
        @endcomponent
    </div>
@endsection

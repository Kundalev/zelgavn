@php($model = $infrastructureItem)
@extends('admin.partials.entity.form')

@section('form')
	@php(Form::setModel($model))

	<div class="mb-5">
		@component('admin.partials.components.tabs')
			@slot('header', ['Основные'])
			@slot('tab0')
				<div class="row">
					<div class="col">
						{{ Form::adminText('title') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminTextarea('description', $model->description, [], 'Описание') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminText('link', $model->link, [], 'Ссылка') }}
					</div>
				</div>
				<div class="row">
					<div class="col-6">
						{{ Form::adminSelect('category_id', $categories, $model->category_id, null, 'Категория') }}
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

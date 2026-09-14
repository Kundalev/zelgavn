@php($model = $page)
@extends('admin.partials.entity.form')

@section('form')
	@component('admin.partials.components.tabs')
		@slot('header', ['Основное', 'Композитный контент', 'SEO'])
		@slot('tab0')
			@php(Form::setModel($model))
		
			<div class="row">
				<div class="col">
					{{ Form::adminText('custom_attributes[title]', $model->custom_attributes->title, [], __('labels.title')) }}
				</div>
				<div class="col">
					{{ Form::adminSlug('slug', $model->slug, ['custom_attributes[title]'], $model->exists) }}
				</div>
			</div>
		
			<div class="row">
				<div class="col-12">
					{{ Form::adminWysiwyg('custom_attributes[content]', $model->custom_attributes->content, [], __('labels.content')) }}
				</div>
			</div>
		
			<div class="row">
				<div class="col-12">
					{{ Form::adminImages('images', $model->images, false, 'main') }}
				</div>
			</div>
			
			<div class="row">
				<div class="col-12">
					{{ Form::adminImages('images', $model->images, true, 'slider', null, 'Изображение в слайдер') }}
				</div>
			</div>
					
{{--			<div class="row">--}}
{{--				<div class="col-12">--}}
{{--					{{ Form::adminImages('images', $model->images, true) }}--}}
{{--				</div>--}}
{{--			</div>--}}
		
			<div class="row">
				<div class="col-12">
					{{ Form::adminWysiwyg('custom_attributes[content_two]', $model->custom_attributes->content_two, [], __('labels.content')) }}
				</div>
			</div>
		@endslot
		@slot('tab1')
			@include('admin.partials.components.grape_composite')
		@endslot
	@endcomponent
@endsection

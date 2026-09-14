@php($model = $apartmentExtra)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные','SEO'])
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
						{{ Form::adminImages('images', $model->mainImages, false, 'main', '', 'Изображение') }}
					</div>
				</div>
				<div class="row">
                    <div class="col-6">
                        {{ Form::adminText('short_content', $model->short_content, null, 'Краткое описание') }}
                    </div>
                </div>
{{--                <div class="row">--}}
{{--                    <div class="col">--}}
{{--                        {{ Form::adminWysiwyg('content') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
            @endslot
        @endcomponent
    </div>
@endsection

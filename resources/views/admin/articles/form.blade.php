@php($model = $article)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'Композитный контент', 'SEO'])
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
                        {{ Form::adminText('main_title', $model->main_title, [
                            'maxlength' => 90,
                            'aria-describedby' => 'main-title-counter',
                            'oninput' => "document.getElementById('main-title-counter').textContent = this.value.length + '/90'",
                        ], 'Краткий заголовок для главной') }}
                        <small id="main-title-counter" class="form-text text-muted">
                            {{ mb_strlen((string) old('main_title', $model->main_title)) }}/90
                        </small>
                    </div>
                </div>
                <div class="row">
					<div class="col">
						{{ Form::adminBoolean('show_on_main', $model->show_on_main,  null, 'Отображать на главной')}}
					</div>
				</div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminDate('date') }}
                    </div>
                </div>
                <div class="row">
					<div class="col-6">
						{{ Form::adminSelect('tag_id', $tags, $model->tag_id, null, 'Тег') }}
					</div>
				</div>

                <div class="row">
                    <div class="col">
                        {{ Form::adminText('short_content') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('content') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->images, false) }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->previews, false, 'preview', null, __('labels.preview')) }}
                    </div>
                </div>
            @endslot
			@slot('tab1')
				@include('admin.partials.components.grape_composite')
			@endslot
        @endcomponent
    </div>
@endsection

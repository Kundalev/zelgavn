@php($model = $event)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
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
                        {{ Form::adminDate('date') }}
                    </div>
                    <div class="col">
                        <label class="form-label js-form__input-label" for="time">Время</label>
                        <input type="time" name="time" id="time" class="form-control" value="{{ $model->time }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminSelect('article_id', ['' => 'Без новости'] + $articles, $model->article_id, null, 'Новость') }}
                    </div>
                    <div class="col-12">
                        {{ Form::adminSelect('hous_type_id', ['' => 'Без дома'] + $houses, $model->hous_type_id, null, 'Дом') }}
                    </div>
                    <div class="col-12">
                        {{ Form::adminText('custom_link', $model->custom_link, null, 'Произвольная ссылка') }}
                    </div>
                    <div class="col-12">
                        {{ Form::adminBoolean('is_show_button', $model->is_show_button,  null, 'Отображать кнопку')}}
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('description') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->previews, false, 'preview', null, __('labels.preview')) }}
                    </div>
                </div>
    </div>
@endsection

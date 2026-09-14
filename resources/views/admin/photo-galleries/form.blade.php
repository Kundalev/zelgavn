@php($model = $photoGallery)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminDate('date', null, [
                'data-date-time-format' => 'MM.YYYY',
                'data-date-time-carbon-format' => 'm.Y',
            ]) }}
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            {{ Form::adminImages('images', $model->images, true) }}
        </div>
    </div>
     <div class="row">
        <div class="col-12">
            {{ Form::adminWysiwyg('custom_attributes[content]',  optional($model->custom_attributes)->content, [], 'Текст') }}
        </div>
    </div>
@endsection

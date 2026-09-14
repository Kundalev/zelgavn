@php($model = $bank)

@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText('title') }}
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            {{ Form::adminImages('images', $model->images, false, 'main') }}
        </div>
    </div>
@endsection

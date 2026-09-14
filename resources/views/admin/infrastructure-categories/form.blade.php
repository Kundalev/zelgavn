@php($model = $infrastructureCategory)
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
                    <div class="col-6">
                        {{ Form::adminImages('images', $model->mainImages, false, 'main', '', 'Иконка') }}
                    </div>
                    <div class="col-6">
                        {{ Form::adminText('hex', $model->hex, null, 'Цвет(HEX)') }}
                    </div>
                </div>
            @endslot
        @endcomponent
    </div>
@endsection

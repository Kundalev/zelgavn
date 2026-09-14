@php($model = $genPlanScheme)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText("title") }}
        </div>
        <div class="col">
            {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
        </div>
        <div class="col">
            {{ Form::adminSelect('type', $genPlanSchemeTypes) }}
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            @include('admin.images-map', [
                'name' => 'imagemap',
                'type' => 'main',
                'multiple' => false,
                'customAttributes' => [],
                'value' => $model->images,
            ])
        </div>
    </div>
@endsection

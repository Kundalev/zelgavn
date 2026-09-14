@php($model = $genPlanCategory)

@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText('title') }}
        </div>
    </div>
@endsection

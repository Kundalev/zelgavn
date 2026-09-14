@php($model = $seoTag)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
    <div class="row">
        <div class="col">
            {{ Form::adminText('url') }}
        </div>
    </div>
    <div class="row">
        <div class="col">
            {{ Form::adminText('title', null, [], __('labels.seoTag[title]')) }}
        </div>
    </div>
    <div class="row">
        <div class="col">
            {{ Form::adminText('keywords', null, [], __('labels.seoTag[keywords]')) }}
        </div>
    </div>
    <div class="row">
        <div class="col">
            {{ Form::adminTextarea('description', null, [], __('labels.seoTag[description]')) }}
        </div>
    </div>
@endsection

@php($model = $component)

@extends('admin.layouts.main')

@push('title', __($sectionPath . '.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::open(['route' => ['admin.page-components.store', $model->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
            @php(Form::setModel($model))

            <div class="card-header">
                <h3 class="card-title">
                    {{ __($sectionPath . '.' . ($model->exists ? 'edit' : 'add')) }}
                    @yield('title')
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminText('custom_attributes[title]', $model->custom_attributes->title, [], __('labels.title')) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminWysiwyg('custom_attributes[description]', $model->custom_attributes->description, [], __('labels.description')) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->images, false) }}
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                @include('admin.partials.entity.form.back')
                @include('admin.partials.entity.form.submit')
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
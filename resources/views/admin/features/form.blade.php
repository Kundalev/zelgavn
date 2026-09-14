@php($model = $feature)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'SEO'])
            @slot('tab0')
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('title') }}
                    </div>
                    
{{--                    <div class="col">--}}
{{--                        {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}--}}
{{--                    </div>--}}
                </div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('href') }}
                    </div>
                    <div class="col">
                        {{ Form::adminSelect('page_id', $getPages) }}
                    </div>
                </div>

{{--                <div class="row">--}}
{{--                    <div class="col">--}}
{{--                        {{ Form::adminDate('date') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminWysiwyg('custom_attributes[short_content]',  optional($model->custom_attributes)->short_content, [], __('labels.short_content')) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminWysiwyg('custom_attributes[content]',  optional($model->custom_attributes)->content, [], __('labels.content')) }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->images, false) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{  Form::adminBoolean('important', $model->important) }}
                    </div>
                </div>

            @endslot
        @endcomponent
    </div>
@endsection

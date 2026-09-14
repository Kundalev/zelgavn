@php($model = $purchaseTerm)
@extends('admin.partials.entity.form')

@section('form')
    <div class="mb-5">
        @php(Form::setModel($model))
        @component('admin.partials.components.tabs')
            @slot('header', ['Основное', "SEO"])
            @slot('tab0')
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('title') }}
                    </div>
                    <div class="col">
                        {{ Form::adminText('slug') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminText('custom_attributes[condition]', optional($model->custom_attributes)->condition, [], __('labels.condition')) }}
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        {{ Form::adminText('short_content') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminTextarea('custom_attributes[preview_content]',  optional($model->custom_attributes)->preview_content, [], 'Текст на превью') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->previews, false, 'preview', null, 'Маленькая иконка для превью') }}
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('content') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminSelectMultiple('bankOffers[]', $bankOffers, $model->bankOffers) }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        {{ Form::adminSelect('custom_attributes[icon]', $icons, optional($model->custom_attributes)->icon, [], __('labels.icon')) }}
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        {{ Form::adminImages('images', $model->images, false) }}
                    </div>
                </div>
                
            @endslot
        @endcomponent
    </div>
@endsection

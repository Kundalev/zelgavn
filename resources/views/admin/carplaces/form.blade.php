@php($model = $carplace)
@extends('admin.layouts.main')

{{--@push('title', __($sectionPath . '.title'))--}}

@section('content')
    <div class="row">
        <div class="col-12">
            <form method="POST" action="{{ route('admin.carplaces.store', ['parking_level_id' => $model->parking_level_id, 'carplace_id' => $model->id]) }}" accept-charset="UTF-8" class="card js-form js-form--slug js-form--back">
                @csrf
            <div class="card-header">
				<h3 class="card-title">
					@if($model->exists)
						Редактировани квартиры
					@else
						Создание квартиры
					@endif
				</h3>
            </div>
            <div class="card-body">
                @php(Form::setModel($model))
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основные', 'SEO'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('title') }}
                                </div>
                                 <div class="col">
                                    {{ Form::adminSelect('status', $model->statuses()) }}
                                </div>
                            </div>
                            <div class="row">
{{--                                <div class="col-6">--}}
{{--                                   {{ Form::adminImages('images', $model->images, false) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-6">--}}
{{--                                   {{ Form::adminImages('images', $model->compareImages, false, 'compare', null, __('labels.compare_image')) }}--}}
{{--                                </div>--}}
                            </div>
                             <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('ecrm_api_id') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('svg_content') }}
                                </div>
                            </div>
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminTextarea("custom_attributes[plan_text]", optional($model->custom_attributes)->plan_text, [], __('labels.plan_text')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminWysiwyg("custom_attributes[plan_under_text]", optional($model->custom_attributes)->plan_under_text, [], __('labels.plan_under_text')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        --}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminText("custom_attributes[title_tur_3d]", optional($model->custom_attributes)->title_tur_3d, [], __('labels.title_tur_3d')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminWysiwyg('custom_attributes[tur_3d]',  optional($model->custom_attributes)->tur_3d, [], __('labels.tur_3d')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        @endslot
                    @endcomponent
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="/admin/parkings/{{ $model->parking_id }}/level/{{ $model->parking_level_id }}/edit?tab=mashinomesta" class="pjax js-back btn btn-default">
                    <i class="fe fe-chevron-left"></i>
                    Назад
                </a>
                @include('admin.partials.entity.form.submit')
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection

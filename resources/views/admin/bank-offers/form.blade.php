@php($model = $bankOffer)

@extends('admin.layouts.main')

@push('title', __('sections.pages.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::model($model, ['route' => [$routeName . '.store', $model], 'class' => 'card js-form js-form--slug js-form--back']) !!}
            <div class="card-header">
                <h3 class="card-title">
                    {{ __($sectionPath . '.' . ($model->exists ? 'edit' : 'add')) }}
                </h3>
                @if($model->exists)
                    <div class="col text-right">
                        <a class="btn btn-sm btn-dark" href="{{ route($routeName. '.datails-order-page', $model->id)  }}">
                            <i class="fe fe-list"></i>
                            Отсортировать детали
                        </a>
                    </div>
                @endif
            </div>
            <div class="card-body">
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основное', 'Детали'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("title") }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("term") }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText("rate") }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("site_name") }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText("site_url") }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->images, false, 'main') }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab1')
                            @foreach($model->custom_attributes->details as $text => $link)
                                <div class="row js-remove-item">
                                    <div class="col-6">
                                        {{ Form::adminText('custom_attributes[details][text][]', $text, [], __('labels.name')) }}
                                    </div>

                                    <div class="col-5">
                                        {{ Form::adminText('custom_attributes[details][link][]', $link, [], __('labels.value')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="button" class="btn btn-error js-btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            <button type="button" class="btn btn-success js-btn-clone">
                                <i class="fa fa-plus"></i>
                                Добавить
                            </button>
                            <div class="d-none js-clone-item">
                                <div class="row js-remove-item">
                                    <div class="col-6">
                                        {{ Form::adminText('custom_attributes[details][text][]', null, [], __('labels.name')) }}
                                    </div>

                                    <div class="col-5">
                                        {{ Form::adminText('custom_attributes[details][link][]', null, [], __('labels.value')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="submit" class="btn btn-error js-btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endslot
                    @endcomponent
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


@php($model = $genPlanObject)

@extends('admin.layouts.main')

@push('title', __('sections.pages.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::model($model, ['route' => [$routeName . '.store', $model], 'class' => 'card js-form js-form--slug js-form--back']) !!}
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('sections.pages.' . ($model->exists ? 'edit' : 'add')) }}
                </h3>
            </div>
            <div class="card-body">
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основное', 'Схема жилья', 'Общие характеристики', 'SEO'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("title") }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminNumber("square_value", $model->square_value, ['step' => 0.001], __('labels.square_value')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminNumber("price", $model->price, ['step' => 0.01], __('labels.price')) }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminSelect('gen_plan_category_id', $genPlanCategories, null, [], __('labels.category')) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->images, true) }}
                                </div>
                            </div>
                            @php($counter = 1)
                            @foreach($model->custom_attributes->contents as $content)
                                <div class="row js-remove-item">
                                    <div class="col-12">
                                        {{ Form::adminText("custom_attributes[contents][$counter][short_content]", $content['short_content'], [], __('labels.short_content')) }}
                                    </div>
                                    <div class="col-11">
                                        {{ Form::adminWysiwyg("custom_attributes[contents][$counter][content]", $content['content'], [], __('labels.content')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="submit" class="btn btn-error js-btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                @php($counter++)
                            @endforeach
                            <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
                                <i class="fa fa-plus"></i>
                                Добавить описание
                            </button>
                            <div class="d-none js-clone-item">
                                <div class="row js-remove-item">
                                    <div class="col-12">
                                        {{ Form::adminText('custom_attributes[contents][js-clone-counter][short_content]', null, [], __('labels.short_content')) }}
                                    </div>
                                    <div class="col-11">
                                        {{ Form::adminWysiwyg('custom_attributes[contents][js-clone-counter][content]', null, [], __('labels.content')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="submit" class="btn btn-error js-btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        @endslot
                        @slot('tab1')
                            @php($counter = 1)
                            @foreach($model->schemas as $schema)
                                <div class="js-remove-item">
                                    <div class="row ">
                                        <input type="hidden" name="{{ "schema[$counter][id]" }}" value="{{ $schema->id }}">
                                        <div class="col-9">
                                            {{ Form::adminText("schema[$counter][custom_attributes][title]", $schema->custom_attributes->title, [], __('labels.title')) }}
                                        </div>
                                        <div class="col-3 mt-6">
                                            <button type="button" class="btn btn-error js-btn-delete">
                                                Удалить схему <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_name]", $schema->custom_attributes->full_square_name, [], __('labels.full_square_name')) }}
                                        </div>

                                        <div class="col-6">
                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_value]", $schema->custom_attributes->full_square_value, [], __('labels.full_square_value')) }}
                                        </div>
                                    </div>
                                    <ul class="list-unstyled  js-sortable" data-link="none">
                                        @foreach($schema->custom_attributes->square_items as $text => $link)

                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", $text, [], __('labels.square_name')) }}
                                                    </div>

                                                    <div class="col-4">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", $link, [], __('labels.square_value')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                        <button type="button" class="btn btn-warning js-btn-clone" data-counter="{{ $counter }}">
                                            <i class="fa fa-plus"></i>
                                            Добавить
                                        </button>
                                        <div class="d-none js-clone-item">
                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", null, [], __('labels.square_name')) }}
                                                    </div>

                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", null, [], __('labels.square_value')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        </div>
                                    </ul>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages("schema[$counter][images]", $schema->images, false, null, null, __('labels.image')) }}
                                        </div>
                                    </div>
                                </div>
                                @php($counter++)
                            @endforeach
                            <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
                                <i class="fa fa-plus"></i>
                                Добавить cхему
                            </button>
                            <div class="d-none js-clone-item">
                                <div class="js-remove-item">
                                    <div class="row ">
                                        <div class="col-9">
                                            {{ Form::adminText("schema[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}
                                        </div>
                                        <div class="col-3 mt-6">
                                            <button type="button" class="btn btn-error js-btn-delete">
                                                Удалить схему <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_name]', 'Общая площадь', [], __('labels.full_square_name')) }}
                                        </div>

                                        <div class="col-5">
                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_value]', null, [], __('labels.full_square_value')) }}
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-warning js-btn-clone" >
                                        <i class="fa fa-plus"></i>
                                        Добавить
                                    </button>
                                    <div class="d-none js-clone-item">
                                        <li class="order__item js-sortable__item js-remove-item" data-id="">
                                            <div class="row">
                                                <div class="order__item-content__icon js-sortable__handle mt-5">
                                                    <i class="fe fe-align-justify"></i>
                                                </div>
                                                <div class="col-5">
                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][text][]', null, [], __('labels.square_name')) }}
                                                </div>

                                                <div class="col-5">
                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][link][]', null, [], __('labels.square_value')) }}
                                                </div>
                                                <div class="col-1 mt-6">
                                                    <button type="submit" class="btn btn-error js-btn-delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages('schema[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endslot
                        @slot('tab2')
                            <ul class="list-unstyled  js-sortable" data-link="none">
                                @foreach($model->custom_attributes->specifications as $text => $link)
                                    <li class="order__item js-sortable__item js-remove-item" data-id="">
                                        <div class="row">
                                            <div class="order__item-content__icon js-sortable__handle mt-5">
                                                <i class="fe fe-align-justify"></i>
                                            </div>
                                            <div class="col-5">
                                                {{ Form::adminText("custom_attributes[specifications][text][]", $text, [], __('labels.name')) }}
                                            </div>

                                            <div class="col-5">
                                                {{ Form::adminText("custom_attributes[specifications][link][]", $link, [], __('labels.value')) }}
                                            </div>
                                            <div class="col-1 mt-6">
                                                <button type="submit" class="btn btn-error js-btn-delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                                <button type="button" class="btn btn-warning js-btn-clone" data-counter="{{ $counter }}">
                                    <i class="fa fa-plus"></i>
                                    Добавить
                                </button>
                                <div class="d-none js-clone-item">
                                    <li class="order__item js-sortable__item js-remove-item" data-id="">
                                        <div class="row">
                                            <div class="order__item-content__icon js-sortable__handle mt-5">
                                                <i class="fe fe-align-justify"></i>
                                            </div>
                                            <div class="col-5">
                                                {{ Form::adminText("custom_attributes[specifications][text][]", null, [], __('labels.name')) }}
                                            </div>

                                            <div class="col-5">
                                                {{ Form::adminText("custom_attributes[specifications][link][]", null, [], __('labels.value')) }}
                                            </div>
                                            <div class="col-1 mt-6">
                                                <button type="submit" class="btn btn-error js-btn-delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                </div>
                            </ul>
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

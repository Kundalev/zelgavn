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
                <div class="col text-right">
                        <a class="btn btn-sm btn-dark" href="{{ route('admin.page-components.order-menu-items-page', $model->slug)  }}">
                            <i class="fe fe-list"></i>
                                Отсортировать
                        </a>
                </div>
            </div>
            <div class="card-body">
                @foreach($model->custom_attributes->menu_items as $text => $link)
                    <div class="row js-remove-item">
                        <div class="col-6">
                            {{ Form::adminText('custom_attributes[menu_items][text][]', $text, [], __('labels.menu_item.text')) }}
                        </div>

                        <div class="col-5">
                            {{ Form::adminText('custom_attributes[menu_items][link][]', $link, [], __('labels.menu_item.link')) }}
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
                                {{ Form::adminText('custom_attributes[menu_items][text][]', null, [], __('labels.menu_item.text')) }}
                            </div>

                            <div class="col-5">
                                {{ Form::adminText('custom_attributes[menu_items][link][]', null, [], __('labels.menu_item.link')) }}
                            </div>
                            <div class="col-1 mt-6">
                                <button type="submit" class="btn btn-error js-btn-delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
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

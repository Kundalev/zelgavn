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
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основные', 'E-mails для уведомлений', 'Заголовки'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[phone]', $model->custom_attributes->phone, [], __('labels.phone')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[phone_clear]', $model->custom_attributes->phone_clear, [], __('labels.phone_clear')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[email]', $model->custom_attributes->email, [], __('labels.email')) }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[sales_office]', $model->custom_attributes->sales_office, [], __('labels.sales_office')) }}
                                </div>
                                <div class="col">
										 {{ Form::adminText('custom_attributes[sales_phone]', $model->custom_attributes->sales_phone, [], 'Телефон отдела продаж') }}
								</div>
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[youtube]', $model->custom_attributes->youtube, [], 'YouTube') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[tg]', $model->custom_attributes->tg, [], __('labels.tg')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[viber]', $model->custom_attributes->viber, [], __('labels.viber')) }}
                                </div>
                                <div class="col">
                                	{{ Form::adminText('custom_attributes[inst]', $model->custom_attributes->inst, [], 'Instagram') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminWysiwyg('custom_attributes[callback_popup_text]', $model->custom_attributes->callback_popup_text, [], __('labels.callback_popup_text')) }}
                                </div>
                                <div class="col"></div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminWysiwyg('custom_attributes[address]', $model->custom_attributes->address, [], __('labels.address')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminWysiwyg('custom_attributes[work_time]', $model->custom_attributes->work_time, [], __('labels.work_time')) }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab1')
                            @foreach($model->custom_attributes->emails as $email)
                                <div class="row js-remove-item">
                                    <div class="col-11">
                                        {{ Form::adminText('custom_attributes[emails][]', $email, [], __('labels.email')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="submit" class="btn btn-error js-btn-delete">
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
                                    <div class="col-11">
                                        {{ Form::adminText('custom_attributes[emails][]', '', '', __('labels.email')) }}
                                    </div>
                                    <div class="col-1 mt-6">
                                        <button type="submit" class="btn btn-error js-btn-delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endslot
                        @slot('tab2')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[building_types]', $model->custom_attributes->building_types, [], __('labels.building_types') . '(главная)') }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText('custom_attributes[immovables_building_types]', $model->custom_attributes->immovables_building_types, [], __('labels.building_types') . '(недвижимость)') }}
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

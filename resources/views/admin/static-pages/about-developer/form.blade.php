@extends('admin.layouts.main')

@push('title', 'О застройщике')

@section('content')
    <h1>О Застройщике</h1>

    <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs border-0 flex-column flex-lg-row" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#main" role="tab" aria-controls="home"
                               aria-selected="true">Основное
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#slider" role="tab" aria-controls="home"
                               aria-selected="true">Слайдер
                            </a>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
    <div class="tab-content" id="myTabContent">
    <div class="row tab-pane fade show active" id="main">
        <div class="col-12">
            {!! Form::open(['route' => ['admin.page-components.store', $component->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
            @php(Form::setModel($component))

            <div class="card-header">
                <h3 class="card-title">
                    {{ __('sections.page-components.' . $component->slug . '.' . ($component->exists ? 'edit' : 'add')) }}
                    @yield('title')
                </h3>
            </div>
            <div class="card-body">
            	<div class="mb-5">
					@component('admin.partials.components.tabs')
						@slot('header', ['Основные', 'SEO'])
						@slot('tab0')
							<div class="row">
								<div class="col">
									{{ Form::adminText('custom_attributes[title]', $component->custom_attributes->title, [], __('labels.title')) }}
								</div>
							</div>
							<div class="row">
			{{--                    <div class="col">--}}
			{{--                        {{ Form::adminText('custom_attributes[subtitle]', $component->custom_attributes->subtitle, [], __('labels.subtitle')) }}--}}
			{{--                    </div>--}}
			{{--                    <div class="col">--}}
			{{--                        {{ Form::adminText('custom_attributes[info_title]', $component->custom_attributes->info_title, [], __('labels.info_title')) }}--}}
			{{--                    </div>--}}
								<div class="col-4">
									{{ Form::adminText('custom_attributes[info_title]', optional($component->custom_attributes)->info_title, [], 'Инфо слева') }}
								</div>
								<div class="col-8">
									{{ Form::adminWysiwyg('custom_attributes[info_content]', optional($component->custom_attributes)->info_content, [], 'Инфо справа') }}
								</div>
							</div>
							<div class="row">
			{{--                    <div class="col-12">--}}
			{{--                        {{ Form::adminText('custom_attributes[short_content]', optional($component->custom_attributes)->short_content, [], __('labels.short_content')) }}--}}
			{{--                    </div>--}}
								<div class="col-12">
									{{ Form::adminText('custom_attributes[content_title]', optional($component->custom_attributes)->content_title, [], 'Заголовок возле описания') }}
								</div>
								<div class="col-12">
									{{ Form::adminWysiwyg('custom_attributes[content]', optional($component->custom_attributes)->content, [], __('labels.content')) }}
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									{{ Form::adminImages('images', $component->images, false, 'main') }}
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

    <div class="row tab-pane fade" id="slider">
        <div class="col-12">
            {!! Form::open(['route' => ['admin.sliders.about-developer-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

            <div class="card-header">
                <h3 class="card-title">
                    {{ __('sections.sliders.about-developer-sliders.edit') }}
                    @yield('title')
                </h3>
            </div>
            <div class="card-body">
                @php($counter = 1)
                @foreach($sliders as $slider)
                    <div class="js-remove-item">
                        <div class="row ">
                            <input type="hidden" name="{{ "slider[$counter][id]" }}" value="{{ $slider->id }}">
                            <div class="col-3">
                                {{ Form::adminText("slider[$counter][custom_attributes][title]", $slider->custom_attributes->title, [], __('labels.title')) }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[$counter][custom_attributes][address]", $slider->custom_attributes->address, [], 'Адрес') }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[$counter][custom_attributes][status]", $slider->custom_attributes->status, [], 'Статус') }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[$counter][custom_attributes][site_url]", $slider->custom_attributes->site_url, [], __('labels.site_url')) }}
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-11">
                                {{ Form::adminImages("slider[$counter][images]", $slider->images, false, null, null, __('labels.image')) }}
                            </div>
                            <div class="col-1 mt-6">
                                <button type="submit" class="btn btn-error js-btn-delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @php($counter++)
                @endforeach
                <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
                    <i class="fa fa-plus"></i>
                    Добавить
                </button>
                <div class="d-none js-clone-item">
                    <div class="js-remove-item">
                        <div class="row ">
                            <div class="col-3">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][address]", null, [], 'Адрес') }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][status]", null, [], 'Статус') }}
                            </div>
                            <div class="col-3">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][site_url]", null, [], __('labels.site_url')) }}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-11">
                                {{ Form::adminImagesMini('slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
                            </div>
                            <div class="col-1 mt-6">
                                <button type="submit" class="btn btn-error js-btn-delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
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
    </div>
@endsection

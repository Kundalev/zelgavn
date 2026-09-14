@extends('admin.layouts.main')

@push('title', 'Главная')

@section('content')
    <h1>Главная</h1>

    <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs border-0 flex-column flex-lg-row" id="myTab" role="tablist">
                    	
{{--                        <li class="nav-item">--}}
{{--                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#about-complex" role="tab" aria-controls="home"--}}
{{--                               aria-selected="true">О Квартале--}}
{{--                            </a>--}}
{{--                        </li>--}}
                        <li class="nav-item active">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#fs" role="tab" aria-controls="home"
                               aria-selected="true">Первый экран
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#territory" role="tab" aria-controls="home"
                               aria-selected="true">Территория комфорта
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#variants" role="tab" aria-controls="home"
                               aria-selected="true">Старт продаж
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#service" role="tab" aria-controls="home"
                               aria-selected="true">Круглосуточная забота
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#about-developer" role="tab" aria-controls="home"
                               aria-selected="true">Надежный девелопер
                            </a>
                        </li>
{{--                        <li class="nav-item">--}}
{{--                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#slider" role="tab" aria-controls="home"--}}
{{--                               aria-selected="true">Слайдер--}}
{{--                            </a>--}}
{{--                        </li>--}}
                        
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-content" id="myTabContent">
{{--        <div class="row tab-pane fade show active" id="about-complex">--}}
{{--            <div class="col-12">--}}
{{--                {!! Form::open(['route' => ['admin.page-components.store', $aboutComplex->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}--}}
{{--                @php(Form::setModel($aboutComplex))--}}

{{--                <div class="card-header">--}}
{{--                    <h3 class="card-title">--}}
{{--                        {{ __('sections.page-components.' . $aboutComplex->slug . '.' . ($aboutComplex->exists ? 'edit' : 'add')) }}--}}
{{--                        @yield('title')--}}
{{--                    </h3>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-12">--}}
{{--                            {{ Form::adminText('custom_attributes[title]', $aboutComplex->custom_attributes->title, [], __('labels.title')) }}--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-12">--}}
{{--                            {{ Form::adminWysiwyg('custom_attributes[description]', $aboutComplex->custom_attributes->description, [], __('labels.description')) }}--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-12">--}}
{{--                            {{ Form::adminImages('images', $aboutComplex->images, false) }}--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-footer text-right">--}}
{{--                    @include('admin.partials.entity.form.back')--}}
{{--                    @include('admin.partials.entity.form.submit')--}}
{{--                </div>--}}
{{--                {!! Form::close() !!}--}}
{{--            </div>--}}
{{--        </div>--}}
        <div id="fs" class="row tab-pane fade show active">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $firstScreen->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($firstScreen))

                <div class="card-header">
                    <h3 class="card-title">
                        Первый экран
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                	<div class="mb-5">
						@component('admin.partials.components.tabs')
							@slot('header', ['Основные', 'SEO'])
							@slot('tab0')
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[title]', $firstScreen->custom_attributes->title, [], __('labels.title')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminImages('images', $firstScreen->images, false) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]',  optional($firstScreen->custom_attributes)->content, [], 'Текст после блока') }}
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
        <div id="territory" class="row tab-pane fade">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $territory->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($territory))

				<div class="card-header">
					<h3 class="card-title">
						Территория абсолютного комфорта
						@yield('title')
					</h3>
				</div>
				<div class="card-body">
					<div class="row">
						<div class="col-12">
							{{ Form::adminWysiwyg('custom_attributes[before_content]',  optional($territory->custom_attributes)->before_content, [], 'Текст до блока') }}
						</div>
					</div>
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title]', $territory->custom_attributes->title, [], __('labels.title')) }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[square]', $territory->custom_attributes->square, [], 'Площадь') }}
                        </div>
                    </div>
                    
                    <div class="row">
						<div class="col-12">
							{{ Form::adminWysiwyg('custom_attributes[content]',  optional($territory->custom_attributes)->content, [], 'Текст') }}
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
        <div id="variants" class="row tab-pane fade">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $variants->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($variants))

				<div class="card-header">
					<h3 class="card-title">
						Старт продаж
						@yield('title')
					</h3>
				</div>
				<div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title]', $variants->custom_attributes->title, [], __('labels.title')) }}
                        </div>
                    </div>
                    <div class="row">
						<div class="col-12">
							{{ Form::adminWysiwyg('custom_attributes[content]',  optional($variants->custom_attributes)->content, [], 'Текст') }}
						</div>
					</div>
					<div class="row">
						<div class="col-6">
							{{ Form::adminText('custom_attributes[btn1_title]',  optional($variants->custom_attributes)->btn1_title, [], 'Кнопка 1 - Текст') }}
						</div>
						<div class="col-6">
							{{ Form::adminText('custom_attributes[btn1_href]',  optional($variants->custom_attributes)->btn1_href, [], 'Кнопка 1 - Ссылка') }}
						</div>
					</div>
					<div class="row">
						<div class="col-6">
							{{ Form::adminText('custom_attributes[btn2_title]',  optional($variants->custom_attributes)->btn2_title, [], 'Кнопка 2 - Текст') }}
						</div>
						<div class="col-6">
							{{ Form::adminText('custom_attributes[btn2_href]',  optional($variants->custom_attributes)->btn2_href, [], 'Кнопка 2 - Ссылка') }}
						</div>
					</div>
					<div class="row">
                        <div class="col-12">
                            {{ Form::adminImages('images', $variants->images, false, null, null, 'Фон') }}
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
        <div id="service" class="row tab-pane fade">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $service->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($service))

				<div class="card-header">
					<h3 class="card-title">
						Круглосуточная забота
						@yield('title')
					</h3>
				</div>
				<div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title]', $service->custom_attributes->title, [], __('labels.title')) }}
                        </div>
                    </div>
                    <div class="row">
						<div class="col-12">
							{{ Form::adminWysiwyg('custom_attributes[content]',  optional($service->custom_attributes)->content, [], 'Текст') }}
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
        <div id="about-developer" class="row tab-pane fade">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $aboutDeveloper->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($aboutDeveloper))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $aboutDeveloper->slug . '.' . ($aboutDeveloper->exists ? 'edit' : 'add')) }}
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title]', $aboutDeveloper->custom_attributes->title, [], __('labels.title')) }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[years]', $aboutDeveloper->custom_attributes->years, [], 'Лет опыта на рынке') }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminWysiwyg('custom_attributes[description]', $aboutDeveloper->custom_attributes->description, [], __('labels.description')) }}
                        </div>
                    </div>
                    
{{--                    <div class="row">--}}
{{--                        <div class="col-12">--}}
{{--                            {{ Form::adminImages('images', $aboutDeveloper->images, true) }}--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
                <div class="card-footer text-right">
                    @include('admin.partials.entity.form.back')
                    @include('admin.partials.entity.form.submit')
                </div>
                {!! Form::close() !!}
            </div>
        </div>
{{--        <div id="slider" class="row tab-pane fade">--}}
{{--            <div class="col-12">--}}
{{--                {!! Form::open(['route' => ['admin.sliders.home-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}--}}

{{--                <div class="card-header">--}}
{{--                    <h3 class="card-title">--}}
{{--                        {{ __('sections.sliders.home-sliders.edit') }}--}}
{{--                        @yield('title')--}}
{{--                    </h3>--}}
{{--                    <div class="col text-right">--}}
{{--                        <a class="btn btn-sm btn-dark" href="{{ route('admin.sliders.home-sliders.order-page')  }}">--}}
{{--                            <i class="fe fe-list"></i>--}}
{{--                            Отсортировать--}}
{{--                        </a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    @php($counter = 1)--}}
{{--                    @foreach($sliders as $slider)--}}
{{--                        <div class="js-remove-item">--}}
{{--                            <div class="row ">--}}
{{--                                <input type="hidden" name="{{ "slider[$counter][id]" }}" value="{{ $slider->id }}">--}}
{{--                                <div class="col-5">--}}
{{--                                    {{ Form::adminText("slider[$counter][custom_attributes][title]", $slider->custom_attributes->title, [], __('labels.title')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-7">--}}
{{--                                    {{ Form::adminText("slider[$counter][custom_attributes][description]", $slider->custom_attributes->description, [], __('labels.description')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row ">--}}
{{--                                --}}
{{--                                <div class="col-4">--}}
{{--                                    {{ Form::adminText("slider[$counter][custom_attributes][button_text]", $slider->custom_attributes->button_text, [], __('labels.button_text')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-4">--}}
{{--                                    {{ Form::adminText("slider[$counter][custom_attributes][button_link]", $slider->custom_attributes->button_link, [], __('labels.button_link')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-1 mt-6">--}}
{{--                                    <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                        <i class="fa fa-trash"></i>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini("slider[$counter][images]", $slider->images, false, null, null, 'Изображение 1920x1080') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini("slider[$counter][images1366]", $slider->images, false, 'images1366', null, 'Изображение 1366x768') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini("slider[$counter][images900]", $slider->images, false, 'images900', null, 'Изображение 900x675') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini("slider[$counter][images360]", $slider->images, false, 'images360', null, 'Изображение 360x800') }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        @php($counter++)--}}
{{--                    @endforeach--}}
{{--                    <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">--}}
{{--                        <i class="fa fa-plus"></i>--}}
{{--                        Добавить--}}
{{--                    </button>--}}
{{--                    <div class="d-none js-clone-item">--}}
{{--                        <div class="js-remove-item">--}}
{{--                            <div class="row ">--}}
{{--                                <div class="col-5">--}}
{{--                                    {{ Form::adminText("slider[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-7">--}}
{{--                                    {{ Form::adminText("slider[js-clone-counter][custom_attributes][description]", null, [], __('labels.description')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="row">--}}
{{--                                --}}
{{--                                <div class="col-4">--}}
{{--                                    {{ Form::adminText("slider[js-clone-counter][custom_attributes][button_text]", null, [], __('labels.button_text')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-4">--}}
{{--                                    {{ Form::adminText("slider[js-clone-counter][custom_attributes][button_link]", null, [], __('labels.button_link')) }}--}}
{{--                                </div>--}}
{{--                                <div class="col-1 mt-6">--}}
{{--                                    <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                        <i class="fa fa-trash"></i>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini('slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, 'Изображение 1920x1080') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini('slider[js-clone-counter][images1366]', new \App\Models\Image\Image(), false, null, null, 'Изображение 1366x768') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini('slider[js-clone-counter][images900]', new \App\Models\Image\Image(), false, null, null, 'Изображение 900x675') }}--}}
{{--                                </div>--}}
{{--                                <div class="col-3">--}}
{{--                                    {{ Form::adminImagesMini('slider[js-clone-counter][images360]', new \App\Models\Image\Image(), false, null, null, 'Изображение 360x800') }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="card-footer text-right">--}}
{{--                    @include('admin.partials.entity.form.back')--}}
{{--                    @include('admin.partials.entity.form.submit')--}}
{{--                </div>--}}
{{--                {!! Form::close() !!}--}}
{{--            </div>--}}
{{--        </div>--}}
        
    </div>
@endsection

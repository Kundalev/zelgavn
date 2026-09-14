@extends('admin.layouts.main')

@push('title', 'О Квартале')

@section('content')
    <h1>Недвижимость</h1>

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
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#apartment_type_pages" role="tab" aria-controls="home"
                               aria-selected="true">Уникальные типы квартир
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
                {!! Form::open(['route' => ['admin.page-components.store', $finishingsText->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($finishingsText))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $finishingsText->slug . '.' . ($finishingsText->exists ? 'edit' : 'add')) }}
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
										{{ Form::adminText('custom_attributes[title]', $finishingsText->custom_attributes->title, [], 'Заголовок') }}
									</div>
									<div class="col-12">
										{{ Form::adminImages('images', $finishingsText->images, false) }}
									</div>
									<div class="col-12">
										{{ Form::adminText('custom_attributes[content_title]', $finishingsText->custom_attributes->content_title, [], 'Заголовок возле текста') }}
									</div>
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]',  optional($finishingsText->custom_attributes)->content, [], 'Текст') }}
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
        <div class="row tab-pane fade show" id="apartment_type_pages">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $finishingsApartmentTypes->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($finishingsApartmentTypes))

                <div class="card-header">
                    <h3 class="card-title">
                    	@if($finishingsApartmentTypes->exists)
                    		Редактирование
						@else
							Добавление
						@endif
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
							<div class="col-12">
								{{ Form::adminText('custom_attributes[title]', $finishingsApartmentTypes->custom_attributes->title, [], 'Заголовок') }}
							</div>
							<div class="col-12">
								{{ Form::adminWysiwyg('custom_attributes[content]',  optional($finishingsApartmentTypes->custom_attributes)->content, [], 'Текст') }}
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

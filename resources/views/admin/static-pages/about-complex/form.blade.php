@extends('admin.layouts.main')

@push('title', 'О Квартале')

@section('content')
    <h1>О Квартале</h1>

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
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#quotes" role="tab" aria-controls="home"
                               aria-selected="true">Цитата
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#benefits" role="tab" aria-controls="home"
                               aria-selected="true">Преимущества
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="home-tab" data-toggle="tab" href="#genplan" role="tab" aria-controls="home"
                               aria-selected="true">Генплан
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
                {!! Form::open(['route' => ['admin.page-components.store', $componentMain->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($componentMain))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $componentMain->slug . '.' . ($componentMain->exists ? 'edit' : 'add')) }}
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
										{{ Form::adminText('custom_attributes[title]', $componentMain->custom_attributes->title, [], __('labels.title')) }}
									</div>
									<div class="col">
										{{ Form::adminText('custom_attributes[subtitle]', $componentMain->custom_attributes->subtitle, [], __('labels.subtitle')) }}
									</div>
									<div class="col">
										{{ Form::adminText('custom_attributes[info_title]', $componentMain->custom_attributes->info_title, [], __('labels.info_title')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminImages('images', $componentMain->images, false) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[link_video]', optional($componentMain->custom_attributes)->link_video, [], __('labels.link_video')) }}
									</div>
								</div>
			
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[short_content]', optional($componentMain->custom_attributes)->short_content, [], __('labels.short_content')) }}
									</div>
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]', optional($componentMain->custom_attributes)->content, [], __('labels.content')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[title_tur_3d]', optional($componentMain->custom_attributes)->title_tur_3d, [], __('labels.title_tur_3d')) }}
									</div>
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[iframe_3d]', optional($componentMain->custom_attributes)->iframe_3d, [], __('labels.tur_3d')) }}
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

        <div class="row tab-pane fade" id="benefits">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $componentBenefits->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($componentBenefits))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $componentBenefits->slug . '.' . ($componentBenefits->exists ? 'edit' : 'add')) }}
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[short_content]', optional($componentBenefits->custom_attributes)->short_content, [], __('labels.short_content')) }}
                        </div>
                        <div class="col-12">
                            {{ Form::adminWysiwyg('custom_attributes[content]', optional($componentBenefits->custom_attributes)->content, [], __('labels.content')) }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminImages('images', $componentBenefits->images, true) }}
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
        <div class="row tab-pane fade" id="quotes">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $componentQuotes->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($componentQuotes))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $componentQuotes->slug . '.' . ($componentQuotes->exists ? 'edit' : 'add')) }}
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            {{ Form::adminText('custom_attributes[name]', optional($componentQuotes->custom_attributes)->name, [], __('labels.name')) }}
                        </div>
                        <div class="col">
                            {{ Form::adminText('custom_attributes[position]', optional($componentQuotes->custom_attributes)->position, [], __('labels.position')) }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminWysiwyg('custom_attributes[content]', optional($componentQuotes->custom_attributes)->content, [], __('labels.content')) }}
                        </div>
                    </div>
                </div>
                <div class="card-body">
                     <div class="row">
                        <div class="col-12">
                            {{ Form::adminImages('images', $componentQuotes->images, false) }}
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
        <div class="row tab-pane fade" id="genplan">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $componentGenplan->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($componentGenplan))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $componentGenplan->slug . '.' . ($componentGenplan->exists ? 'edit' : 'add')) }}
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                     <div class="row">
                        <div class="col-12">
                            {{ Form::adminImages('images', $componentGenplan->images, false) }}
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

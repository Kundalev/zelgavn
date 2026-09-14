@extends('admin.layouts.main')

@push('title', 'Умный дом')

@section('content')
    <h1>Умный дом</h1>

    <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs border-0 flex-column flex-lg-row" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#main" role="tab" aria-controls="home"
                               aria-selected="true">Текстовый блок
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
                {!! Form::open(['route' => ['admin.page-components.store', $smartHouseText->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($smartHouseText))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $smartHouseText->slug . '.' . ($smartHouseText->exists ? 'edit' : 'add')) }}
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
										{{ Form::adminText('custom_attributes[title]', optional($smartHouseText->custom_attributes)->title, [], __('labels.title')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]', optional($smartHouseText->custom_attributes)->content, [], __('labels.content')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[google_play]', optional($smartHouseText->custom_attributes)->google_play, [], __('labels.google_play_link')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[app_store]', optional($smartHouseText->custom_attributes)->app_store, [], __('labels.app_store_link')) }}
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
    </div>
@endsection

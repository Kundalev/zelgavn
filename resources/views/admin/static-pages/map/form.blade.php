@extends('admin.layouts.main')

@push('title', 'О застройщике')

@section('content')
    <h1>Генплан</h1>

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
									<div class="col-12">
										{{ Form::adminText('custom_attributes[title]', $component->custom_attributes->title, [], __('labels.title')) }}
									</div>
								</div>
								<div class="row">
									<div class="col-12">
										{{ Form::adminWysiwyg('custom_attributes[content]', optional($component->custom_attributes)->content, [], __('labels.content')) }}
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

@extends('admin.layouts.main')

@push('title', 'Политика конфиденциальности')

@section('content')
    <h1>Политика конфиденциальности</h1>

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
                {!! Form::open(['route' => ['admin.page-components.store', $privacyPolicy->slug], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($privacyPolicy))

                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('sections.page-components.' . $privacyPolicy->slug . '.' . ($privacyPolicy->exists ? 'edit' : 'add')) }}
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
                                        {{ Form::adminText('custom_attributes[title]', optional($privacyPolicy->custom_attributes)->title, [], __('labels.title')) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        {{ Form::adminWysiwyg('custom_attributes[content]', optional($privacyPolicy->custom_attributes)->content, [], __('labels.content')) }}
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

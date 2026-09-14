@extends('admin.layouts.main')

@push('title', 'Экскурсия в зеленую гавань')

@section('content')
    <h1>Экскурсия в зеленую гавань</h1>

    <div class="row row-cards row-deck">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs border-0 flex-column flex-lg-row" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="single-photo-tab" data-toggle="tab" href="#single-photo" role="tab" aria-controls="single-photo"
                            aria-selected="false">Главное фото
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" id="main-tab" data-toggle="tab" href="#main" role="tab" aria-controls="main"
                               aria-selected="true">Основное
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="slider-tab" data-toggle="tab" href="#slider" role="tab" aria-controls="slider"
                               aria-selected="false">Слайдер
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="cards-tab" data-toggle="tab" href="#cards" role="tab" aria-controls="cards"
                               aria-selected="false">Карточки
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="icons-tab" data-toggle="tab" href="#icons" role="tab" aria-controls="icons"
                            aria-selected="false">Иконки для карточек
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="offer-tab" data-toggle="tab" href="#offer" role="tab" aria-controls="offer"
                               aria-selected="false">Наши предложения
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.page-components.store', $harborExcursionText->slug ?? 'harbor-excursion-text'], 'class' => 'card js-form js-form--slug js-form--back']) !!}
                @php(Form::setModel($harborExcursionText))

                <div class="card-header">
                    <h3 class="card-title">
                        Основное
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            {{ Form::adminTextArea('custom_attributes[desc]', $harborExcursionText->custom_attributes->desc ?? '', [], 'Текст над карточками') }}
                        </div>
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title1]', $harborExcursionText->custom_attributes->title1 ?? '', [], 'Текст под наши предложения черный') }}
                        </div>
                        <div class="col-12">
                            {{ Form::adminText('custom_attributes[title2]', $harborExcursionText->custom_attributes->title2 ?? '', [], 'Текст под наши предложения серый') }}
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

        <div class="row tab-pane fade" id="single-photo" role="tabpanel" aria-labelledby="single-photo-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.sliders.harbor-excursion-single-photo-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

                <div class="card-header">
                    <h3 class="card-title">
                        Одиночное фото
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    @php($counter = 1)
                    @foreach($singlePhotoSliders as $slider)
                        <div class="js-remove-item">
                            <input type="hidden" name="{{ "single_photo_slider[$counter][id]" }}" value="{{ $slider->id }}">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImages("single_photo_slider[$counter][images]", $slider->images ?? [], false, null, null, 'Главное фото') }}
                                    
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
                    <div class="d-none js-clone-item">
                        <div class="js-remove-item">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImagesMini('single_photo_slider[js-clone-counter][images][photo]', new \App\Models\Image\Image(), false, null, null, 'Одиночное фото') }}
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

        <div class="row tab-pane fade" id="slider" role="tabpanel" aria-labelledby="slider-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.sliders.harbor-excursion-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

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

        <div class="row tab-pane fade" id="cards" role="tabpanel" aria-labelledby="gallery-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.sliders.harbor-excursion-gallery-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

                <div class="card-header">
                    <h3 class="card-title">
                        Карточки
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    @php($counter = 1)
                    @foreach($gallerySliders as $slider)
                        <div class="js-remove-item">
                            <div class="row">
                                <input type="hidden" name="{{ "gallery_slider[$counter][id]" }}" value="{{ $slider->id }}">
                                <div class="col-3">
                                    {{ Form::adminText("gallery_slider[$counter][custom_attributes][title]", $slider->custom_attributes->title ?? '', [], 'Заголовок') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("gallery_slider[$counter][custom_attributes][description]", $slider->custom_attributes->description ?? '', [], 'Описание') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImages("gallery_slider[$counter][images]", $slider->images, false, null, null, __('labels.image')) }}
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
                        Добавить объект
                    </button>
                    <div class="d-none js-clone-item">
                        <div class="js-remove-item">
                            <div class="row">
                                <div class="col-3">
                                    {{ Form::adminText("gallery_slider[js-clone-counter][custom_attributes][title]", null, [], 'Заголовок') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg("gallery_slider[js-clone-counter][custom_attributes][description]", null, [], 'Описание') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImagesMini('gallery_slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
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

        <div class="row tab-pane fade" id="icons" role="tabpanel" aria-labelledby="icons-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.sliders.harbor-excursion-icon-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

                <div class="card-header">
                    <h3 class="card-title">
                        Иконки
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    @php($counter = 1)
                    @foreach($iconSliders as $slider)
                        <div class="js-remove-item">
                            <input type="hidden" name="{{ "icon_slider[$counter][id]" }}" value="{{ $slider->id }}">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImages("icon_slider[$counter][images]", $slider->images    ?? [], false, null, null, 'Иконка (48x48)') }}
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
                        Добавить иконку
                    </button>
                    <div class="d-none js-clone-item">
                        <div class="js-remove-item">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminImagesMini('icon_slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, 'Иконка (48x48)') }}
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

        <div class="row tab-pane fade" id="offer" role="tabpanel" aria-labelledby="offer-tab">
            <div class="col-12">
                {!! Form::open(['route' => ['admin.sliders.harbor-excursion-gallery-offer-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

                <div class="card-header">
                    <h3 class="card-title">
                        Предложения
                        @yield('title')
                    </h3>
                </div>
                <div class="card-body">
                    @php($counter = 1)
                    @foreach($galleryOfferSliders as $slider)
                        <div class="js-remove-item">
                            <input type="hidden" name="{{ "gallery_offer_slider[$counter][id]" }}" value="{{ $slider->id }}">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminText("gallery_offer_slider[$counter][custom_attributes][description]", $slider->custom_attributes->description ?? '', [], 'Описание предложения') }}
                                </div>
                                <div class="col-1">
                                    <button type="submit" class="btn btn-error js-btn-delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-11">
                                    {{ Form::adminImages("gallery_offer_slider[$counter][images]", $slider->images, false, null, null, __('labels.image')) }}
                                </div>
                            </div>
                        </div>
                        @php($counter++)
                    @endforeach
                    <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
                        <i class="fa fa-plus"></i>
                        Добавить предложение
                    </button>
                    <div class="d-none js-clone-item">
                        <div class="js-remove-item">
                            <div class="row">
                                <div class="col-11">
                                    {{ Form::adminText("gallery_offer_slider[js-clone-counter][custom_attributes][description]", null, [], 'Описание предложения') }}
                                </div>
                                <div class="col-1">
                                    <button type="submit" class="btn btn-error js-btn-delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-11">
                                    {{ Form::adminImagesMini('gallery_offer_slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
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

@extends('admin.layouts.main')

@push('title', __($sectionPath . '.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::open(['route' => ['admin.sliders.home-sliders.store'], 'class' => 'card js-form js-form--slug js-form--back']) !!}

            <div class="card-header">
                <h3 class="card-title">
                    {{ __($sectionPath . '.' . 'edit') }}
                    @yield('title')
                </h3>
            </div>
            <div class="card-body">
                @php($counter = 1)
                @foreach($sliders as $slider)
                    <div class="js-remove-item">
                        <div class="row ">
                            <input type="hidden" name="{{ "slider[$counter][id]" }}" value="{{ $slider->id }}">
                            <div class="col-5">
                                {{ Form::adminText("slider[$counter][custom_attributes][title]", $slider->custom_attributes->title, [], __('labels.title')) }}
                            </div>
                            <div class="col-7">
                                {{ Form::adminText("slider[$counter][custom_attributes][description]", $slider->custom_attributes->description, [], __('labels.description')) }}
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-3">
                                {{ Form::adminImagesMini("slider[$counter][images]", $slider->images, false, null, null, __('labels.image')) }}
                            </div>
                            <div class="col-4">
                                {{ Form::adminText("slider[$counter][custom_attributes][button_text]", $slider->custom_attributes->button_text, [], __('labels.button_text')) }}
                            </div>
                            <div class="col-4">
                                {{ Form::adminText("slider[$counter][custom_attributes][button_link]", $slider->custom_attributes->button_link, [], __('labels.button_link')) }}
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
                            <div class="col-5">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}
                            </div>
                            <div class="col-7">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][description]", null, [], __('labels.description')) }}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">
                                {{ Form::adminImagesMini('slider[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
                            </div>
                            <div class="col-4">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][button_text]", null, [], __('labels.button_text')) }}
                            </div>
                            <div class="col-4">
                                {{ Form::adminText("slider[js-clone-counter][custom_attributes][button_link]", null, [], __('labels.button_link')) }}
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
@endsection

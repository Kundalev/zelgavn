@php($model = $housType)

@extends('admin.layouts.main')

@push('title', __('sections.pages.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::model($model, ['route' => [$routeName . '.store', $model], 'class' => 'card js-form js-form--slug js-form--back']) !!}
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('sections.pages.' . ($model->exists ? 'edit' : 'add')) }}
                </h3>
            </div>
            <div class="card-body">
                <div class="mb-5">
                    @php($houseTabs = ['Основное', 'Контент', 'Схема жилья', 'Планировки 3D', 'Этажи', 'SEO', 'Забота о комфорте', 'Паркинг', 'Описание в табах'])
                    @if(config('window_orientation_lab.enabled') && $model->exists)
                        @php($houseTabs[] = 'Ориентация окон — TEST')
                    @endif
                    @if(config('windows.enabled', true) && $model->exists)
                        @php($windowsTab = count($houseTabs))
                        @php($houseTabs[] = 'Окна')
                    @endif
                    {{-- Isolated read-only Windows 2.0 test tab; old tabs untouched. --}}
                    @if(config('windows_v2.enabled', false) && $model->exists)
                        @php($windowsV2Tab = count($houseTabs))
                        @php($houseTabs[] = 'Окна 2.0 — TEST')
                    @endif
                    @component('admin.partials.components.tabs')
{{--                        @slot('header', ['Основное', 'Схема жилья', 'Общие характеристики', 'Планировки 3D', 'Этажи', "SEO", "Забота о комфорте", 'Паркинг'])--}}
                        @slot('header', $houseTabs)
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("title") }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('ecrm_api_id') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[object_number]", optional($model->custom_attributes)->object_number, [], 'Номер объекта') }}
                                </div>
                            </div>
                            {{--                            <div class="row">--}}
                            {{--                                <div class="col-12">--}}
                            {{--                                    {{ Form::adminText("square_value", $model->custom_attributes->square_value, [], __('labels.square_value')) }}--}}
                            {{--                                </div>--}}
                            {{--                            </div>--}}
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[square_value]", optional($model->custom_attributes)->square_value, [], __('labels.square_value')) }}
                                </div>
                            </div>
                            {{-- «Дата сдачи дома» and «Срок сдачи»: quarter + year (App\Services\HouseDeliveryDate). The site keeps showing
                                 the text field, which is set to «N квартал ГГГГ» from them on save. --}}
                            @php($deliveryQuarters = \App\Services\HouseDeliveryDate::quarterOptions())
                            @foreach(['finish' => 'Дата сдачи дома', 'complete' => 'Срок сдачи'] as $deliveryField => $deliveryLabel)
                                @php($deliveryDate = \App\Services\HouseDeliveryDate::forForm($model, $deliveryField))
                                <div class="row">
                                    <div class="col-6">
                                        {{ Form::adminSelect("custom_attributes[{$deliveryField}_quarter]", $deliveryQuarters, $deliveryDate['quarter'], null, $deliveryLabel . ': квартал') }}
                                    </div>
                                    <div class="col-6">
                                        {{ Form::adminNumber("custom_attributes[{$deliveryField}_year]", $deliveryDate['year'], ['min' => 2000, 'max' => 2100, 'step' => 1, 'placeholder' => 'Например, 2027'], $deliveryLabel . ': год') }}
                                    </div>
                                    @if($deliveryDate['note'])
                                        <div class="col-12 mb-3 js-delivery-date-note">
                                            <small class="text-muted">Сейчас на сайте: «{{ $deliveryDate['note'] }}». Если изменить квартал или год, текст станет «N квартал ГГГГ».</small>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                            <div class="row">
                                <div class="col-6">
                                    {{ Form::adminText("custom_attributes[video_btn_title]", optional($model->custom_attributes)->video_btn_title, [], 'Надпись на кнопке с видео') }}
                                </div>
                                <div class="col-6">
                                    {{ Form::adminText("custom_attributes[video_btn_link]", optional($model->custom_attributes)->video_btn_link, [], 'Ссылка на кнопке с видео') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[building_type]", optional($model->custom_attributes)->building_type, [], __('labels.building_type')) }}
                                </div>
                            </div>
{{--                            <div class="row">--}}
{{--								<div class="col-6">--}}
{{--									{{ Form::adminSelectMultiple('purchaseTerms[]', $purchaseTerms, $model->purchaseTerms, null, 'Условия покупки') }}--}}
{{--								</div>--}}
{{--							</div>--}}
							<div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[additionally]", optional($model->custom_attributes)->additionally, [], 'Дополнительно') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[promo]", optional($model->custom_attributes)->promo, [], 'Произвольная цена') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->images, false) }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->sliderTopImages, true, 'slider_top', null, 'Слайдер') }}
                                </div>
                            </div>

							<div class="row">
								<div class="col-12">
									{{ Form::adminImages('images', $model->mapBalloons, false, 'map_balloon', null, 'Изображение для балуна карты') }}
								</div>
							</div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group js-form__wrapper">
                                        <label class="form-label js-form__input-label">Видео</label>

                                        @if($model->file)
                                            <div class="mb-2">
                                                <video controls style="max-width: 300px; max-height: 200px;">
                                                    <source src="{{ $model->file->url }}" type="video/mp4">
                                                </video>
                                                <br>
                                                <span class="text-muted">{{ $model->file->name }}</span>
                                            </div>

                                            <div class="form-check">
                                                <input type="checkbox"
                                                    class="form-check-input"
                                                    id="delete_video"
                                                    name="delete_video"
                                                    value="1">
                                                <label class="form-check-label" for="delete_video">
                                                    Удалить видео
                                                </label>
                                            </div>
                                        @endif

                                        <div class="mt-2">
                                            <label class="form-label">Загрузить новое видео</label>
                                            <input type="file" name="file" accept="video/*" class="form-control-file">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->screenGenplanImages, false, 'screen_genplan', '', 'Скрин генплана') }}
                                </div>
                            </div>

                            <div class="row">
								<div class="col-6">
									{{ Form::adminRadios('hide_for_users', [false => 'Нет', true => 'Да'], $model->hide_for_users,  null, 'Скрыть для пользователей')}}
								</div>
							</div>

                            <div class="row">
                                <div class="col-4">
                                    <label>Широта (lat):</label>
                                    <span>{{ data_get($model, 'mapPoint.coordinates.lat') ?? 'Не установлена' }}</span>
                                </div>
                                <div class="col-4">
                                    <label>Долгота (lng):</label>
                                    <span>{{ data_get($model, 'mapPoint.coordinates.lng') ?? 'Не установлена' }}</span>
                                </div>
                            </div>

{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminSelectMultiple('features[]', $features, $model->features) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            @php($counter = 1)--}}
{{--                            @foreach($model->custom_attributes->contents as $content)--}}
{{--                                <div class="row js-remove-item">--}}
{{--                                    <div class="col-12">--}}
{{--                                        {{ Form::adminText("custom_attributes[contents][$counter][short_content]", $content['short_content'], [], __('labels.short_content')) }}--}}
{{--                                    </div>--}}
{{--                                    <div class="col-11">--}}
{{--                                        {{ Form::adminWysiwyg("custom_attributes[contents][$counter][content]", $content['content'], [], __('labels.content')) }}--}}
{{--                                    </div>--}}
{{--                                    <div class="col-1 mt-6">--}}
{{--                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                            <i class="fa fa-trash"></i>--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @php($counter++)--}}
{{--                            @endforeach--}}
{{--                            <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">--}}
{{--                                <i class="fa fa-plus"></i>--}}
{{--                                Добавить описание--}}
{{--                            </button>--}}
{{--                            <div class="d-none js-clone-item">--}}
{{--                                <div class="row js-remove-item">--}}
{{--                                    <div class="col-12">--}}
{{--                                        {{ Form::adminText('custom_attributes[contents][js-clone-counter][short_content]', null, [], __('labels.short_content')) }}--}}
{{--                                    </div>--}}
{{--                                    <div class="col-11">--}}
{{--                                        {{ Form::adminWysiwyg('custom_attributes[contents][js-clone-counter][content]', null, [], __('labels.content')) }}--}}
{{--                                    </div>--}}
{{--                                    <div class="col-1 mt-6">--}}
{{--                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                            <i class="fa fa-trash"></i>--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-12">--}}
{{--                                {{ Form::adminText("custom_attributes[title_tur_3d]", optional($model->custom_attributes)->title_tur_3d, [], __('labels.title_tur_3d')) }}--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminWysiwyg('custom_attributes[tur_3d]',  optional($model->custom_attributes)->tur_3d, [], __('labels.tur_3d')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        @endslot
                        @slot('tab1')
                        	<div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('custom_attributes[content_first]',  optional($model->custom_attributes)->content_first, [], 'Текст в начале') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[content_label]", optional($model->custom_attributes)->content_label, [], 'Лейбл') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[content_title]", optional($model->custom_attributes)->content_title, [], 'Заголовок контента') }}
                                </div>
                            </div>
                            <div class="row">
								<div class="col-6">
									{{ Form::adminRadios('custom_attributes[content_without_columns]', [false => 'Столбцами', true => 'Классический'], $model->content_without_columns,  null, 'Вывод контента')}}
								</div>
							</div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[content]', optional($model->custom_attributes)->content, [], 'Контент') }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[content_short]', optional($model->custom_attributes)->content_short, [], 'Краткое описание (вывод на квартирах)') }}
                                </div>
                            </div>
                            <hr>
                            <label class="form-label js-form__input-label">Параметры</label>
							<div class="row">
								@for ($i = 0; $i < 3; $i++)
									<div class="col-4">
										<div class="row">
											<div class="col-6">
												{{ Form::adminText("custom_attributes[stats][{$i}][value]", optional($model->custom_attributes)->title_about, [], 'Значение') }}
											</div>
											<div class="col-6">
												{{ Form::adminText("custom_attributes[stats][{$i}][postfix]", optional($model->custom_attributes)->title_about, [], 'Постфикс') }}
											</div>
										</div>
										<div class="row">
											<div class="col-12">
												{{ Form::adminText("custom_attributes[stats][{$i}][title]", optional($model->custom_attributes)->title_about, [], 'Название') }}
											</div>
										</div>
									</div>
								@endfor
							</div>
							<hr>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('custom_attributes[content_last]', optional($model->custom_attributes)->content_last, [], 'Текст в конце') }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab2')
                            @php($counter = 1)
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->images, false, 'hint') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->images, false, 'svg') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('custom_attributes[svg_content]',  optional($model->custom_attributes)->svg_content, [], __('labels.svg_content')) }}
                                </div>
                            </div>
                            @foreach($model->schemas as $schema)
                                <div class="js-remove-item">
                                    <div class="row ">
                                        <input type="hidden" name="{{ "schema[$counter][id]" }}"
                                               value="{{ $schema->id }}">
                                        <div class="col-9">
                                            {{ Form::adminText("schema[$counter][custom_attributes][title]", $schema->custom_attributes->title, [], __('labels.title')) }}
                                        </div>
                                        <div class="col-3 mt-6">
                                            <button type="button" class="btn btn-error js-btn-delete">
                                                Удалить схему <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_name]", $schema->custom_attributes->full_square_name, [], __('labels.full_square_name')) }}
                                        </div>

                                        <div class="col-6">
                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_value]", $schema->custom_attributes->full_square_value, [], __('labels.full_square_value')) }}
                                        </div>
                                    </div>
                                    <ul class="list-unstyled  js-sortable" data-link="none">
                                        @foreach($schema->custom_attributes->square_items as $text => $link)

                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", $text, [], __('labels.square_name')) }}
                                                    </div>

                                                    <div class="col-4">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", $link, [], __('labels.square_value')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                        <button type="button" class="btn btn-warning js-btn-clone"
                                                data-counter="{{ $counter }}">
                                            <i class="fa fa-plus"></i>
                                            Добавить
                                        </button>
                                        <div class="d-none js-clone-item">
                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", null, [], __('labels.square_name')) }}
                                                    </div>

                                                    <div class="col-5">
                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", null, [], __('labels.square_value')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        </div>
                                    </ul>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages("schema[$counter][images]", $schema->mainSvgImage, true, null, null, __('labels.image')) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages("schema[$counter][svg_image]", $schema->sliderImages, true, 'svg', null, __('labels.image')) }}
                                        </div>
                                    </div>
                                    <ul class="list-unstyled  js-sortable" data-link="none">
                                        @foreach($schema->custom_attributes->svg_content_apartment as $key => $text)

                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-10">
                                                        {{ Form::adminTextarea("schema[$counter][custom_attributes][svg_content_apartment][text][]", $text, [], __('labels.code_outline_apartment')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                        <button type="button" class="btn btn-warning js-btn-clone"
                                                data-counter="{{ $counter }}">
                                            <i class="fa fa-plus"></i>
                                            Добавить
                                        </button>
                                        <div class="d-none js-clone-item">
                                            <li class="order__item js-sortable__item js-remove-item" data-id="">
                                                <div class="row">
                                                    <div class="order__item-content__icon js-sortable__handle mt-5">
                                                        <i class="fe fe-align-justify"></i>
                                                    </div>
                                                    <div class="col-10">
                                                        {{ Form::adminTextarea("schema[$counter][custom_attributes][svg_content_apartment][text][]", null, [], __('labels.code_outline_apartment')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </li>
                                        </div>
                                    </ul>
                                </div>
                                @php($counter++)
                            @endforeach
                            <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
                                <i class="fa fa-plus"></i>
                                Добавить cхему
                            </button>
                            <div class="d-none js-clone-item">
                                <div class="js-remove-item">
                                    <div class="row ">
                                        <div class="col-9">
                                            {{ Form::adminText("schema[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}
                                        </div>
                                        <div class="col-3 mt-6">
                                            <button type="button" class="btn btn-error js-btn-delete">
                                                Удалить схему <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_name]', 'Общая площадь', [], __('labels.full_square_name')) }}
                                        </div>

                                        <div class="col-5">
                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_value]', null, [], __('labels.full_square_value')) }}
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-warning js-btn-clone">
                                        <i class="fa fa-plus"></i>
                                        Добавить
                                    </button>
                                    <div class="d-none js-clone-item">
                                        <li class="order__item js-sortable__item js-remove-item" data-id="">
                                            <div class="row">
                                                <div class="order__item-content__icon js-sortable__handle mt-5">
                                                    <i class="fe fe-align-justify"></i>
                                                </div>
                                                <div class="col-5">
                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][text][]', null, [], __('labels.square_name')) }}
                                                </div>

                                                <div class="col-5">
                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][link][]', null, [], __('labels.square_value')) }}
                                                </div>
                                                <div class="col-1 mt-6">
                                                    <button type="submit" class="btn btn-error js-btn-delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages('schema[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            {{ Form::adminImages("schema[js-clone-counter][svg_image]", new \App\Models\Image\Image(), true, 'svg', null, __('labels.image')) }}
                                        </div>
                                    </div>

                                    <button type="button" class="btn btn-warning js-btn-clone">
                                        <i class="fa fa-plus"></i>
                                        Добавить
                                    </button>
                                    <div class="d-none js-clone-item">
                                        <li class="order__item js-sortable__item js-remove-item" data-id="">
                                            <div class="row">
                                                <div class="order__item-content__icon js-sortable__handle mt-5">
                                                    <i class="fe fe-align-justify"></i>
                                                    <div class="col-10">
                                                        {{ Form::adminTextarea("schema[js-clone-counter][custom_attributes][svg_content_apartment][text][]", null, [], __('labels.code_outline_apartment')) }}
                                                    </div>
                                                    <div class="col-1 mt-6">
                                                        <button type="submit" class="btn btn-error js-btn-delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </div>
                                </div>
                            </div>
                        @endslot
{{--                        @slot('tab2')--}}
{{--                            <ul class="list-unstyled  js-sortable" data-link="none">--}}
{{--                                @foreach($model->custom_attributes->specifications as $text => $link)--}}
{{--                                    <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                <i class="fe fe-align-justify"></i>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-5">--}}
{{--                                                {{ Form::adminText("custom_attributes[specifications][text][]", $text, [], __('labels.name')) }}--}}
{{--                                            </div>--}}

{{--                                            <div class="col-5">--}}
{{--                                                {{ Form::adminText("custom_attributes[specifications][link][]", $link, [], __('labels.value')) }}--}}
{{--                                            </div>--}}
{{--                                            <div class="col-1 mt-6">--}}
{{--                                                <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                    <i class="fa fa-trash"></i>--}}
{{--                                                </button>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                @endforeach--}}
{{--                                <button type="button" class="btn btn-warning js-btn-clone"--}}
{{--                                        data-counter="{{ $counter }}">--}}
{{--                                    <i class="fa fa-plus"></i>--}}
{{--                                    Добавить--}}
{{--                                </button>--}}
{{--                                <div class="d-none js-clone-item">--}}
{{--                                    <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                        <div class="row">--}}
{{--                                            <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                <i class="fe fe-align-justify"></i>--}}
{{--                                            </div>--}}
{{--                                            <div class="col-5">--}}
{{--                                                {{ Form::adminText("custom_attributes[specifications][text][]", null, [], __('labels.name')) }}--}}
{{--                                            </div>--}}

{{--                                            <div class="col-5">--}}
{{--                                                {{ Form::adminText("custom_attributes[specifications][link][]", null, [], __('labels.value')) }}--}}
{{--                                            </div>--}}
{{--                                            <div class="col-1 mt-6">--}}
{{--                                                <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                    <i class="fa fa-trash"></i>--}}
{{--                                                </button>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </li>--}}
{{--                                </div>--}}
{{--                            </ul>--}}
{{--                        @endslot--}}
                        @slot('tab3')
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[plan3d_title]', optional($model->custom_attributes)->plan3d_title, [], __('labels.title')) }}
                                </div>

                                <div class="col-12">
{{--                                    {{ Form::adminImages('images', $model->plans3d, true, 'plan3d') }}--}}
                                    {{ Form::adminImagesDescripted('images', $model->plans3d, true, 'plan3d') }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab4')
                            <div class="card">
                                <div class="card-status bg-blue"></div>
                                <div class="card-header">
                                    <div class="row justify-content-between d-flex flex-grow-1">
                                        <div class="col">
                                            <h3 class="card-title">
                                                <div class="tag tag-primary tag-upper">Этажи</div>
                                            </h3>
                                        </div>
                                        <div class="col text-right">
                                        	@if($model->id)
												<a class="btn btn-sm btn-success" href="{{ route('admin.floors.add', ['hous_type_id' => $model->id]) }}">
													<i class="fe fe-plus"></i>
													Добавить этаж
												</a>
											@else
												Перед добавлением этажа необходимо сохранить дом
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @php($floors = $model->floors()->orderBy('id')->get())
                             @if(!$floors->isEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table">
                                        <thead>
                                        <tr>
                                            <th class="text-center w-1">#</th>
                                            <th>Заголовок</th>
                                            <th>Создан</th>
                                            <th class="text-center"></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($floors as $floor)
                                            <tr class="js-fast__wrapper" data-fast-link="#">
                                                <td class="text-center">
                                                    <div class="small text-muted">{{ $floor->id }}</div>
                                                </td>
                                                <td>
                                                    <div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
                                                        <a href="{{ route('admin.floors.edit', ['hous_type_id' => $model->id, 'floor_id' => $floor->id]) }}">
                                                            {{ $floor->title }}
                                                        </a>
                                                    </div>
                                                </td>

                                                <td>
                                                    <div class="small text-muted">{{ $floor->created_at->format('d.m.Y H:i') }}</div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="item-action text-right">
                                                        <a href="{{ route('admin.floors.edit', ['hous_type_id' => $model->id, 'floor_id' => $floor->id]) }}" class="ml-2" data-toggle="tooltip" title="" data-original-title="Редактировать">
                                                            <i class="fe fe-edit-2"></i>
                                                        </a>
                                                        <a href="{{ route('admin.floors.delete', ['hous_type_id' => $model->id, 'floor_id' => $floor->id]) }}" class="ml-2 js-confirm-delete" data-question="Удалить этаж и все его квартиры со связанными данными?" data-toggle="tooltip" title="" data-original-title="Удалить">
                                                            <i class="fe fe-trash text-danger"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div style="padding: .5rem 1.5rem">
                                    <p>Этажей нет</p>
                                </div>
                            @endif
                            </div>
                        @endslot
                        @slot('tab6')
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[life_title]', optional($model->custom_attributes)->life_title, [], __('labels.title')) }}
                                </div>
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[life_content]', optional($model->custom_attributes)->life_content, [], __('labels.content')) }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->lifeImages, true, 'life', '', 'Изображения') }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab7')
                        	<div class="row">
                                <div class="col-12">
                                     {{ Form::adminSelect('parking_id', ['' => 'Нет'] + $parkings, $model->parking ? $model->parking->id : null, null, 'Паркинг') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[parking_content]',  optional($model->custom_attributes)->parking_content, [], 'Контент') }}
                                </div>
                            </div>
                        @endslot
                        @slot('tab8')
							<div class="row">
								@for ($i = 0; $i < 5; $i++)
                                    <div class="col-12 mb-4">
                                        <label class="form-label js-form__input-label">Таб {{ $i + 1 }}</label>
                                        <div class="row">
                                            <div class="col-5">
                                                {{ Form::adminText("custom_attributes[tabs][{$i}][title]", $tabs[$i]['title'] ?? '', [], 'Заголовок') }}
                                            </div>
                                            <div class="col-7">
                                                {{ Form::adminWysiwyg("custom_attributes[tabs][{$i}][content]", $tabs[$i]['content'] ?? '', [], 'Описание', 6) }}
                                            </div>
                                        </div>
                                    </div>
                                @endfor
							</div>
                        @endslot
                        @slot('tab9')
                            @include('admin.hous-types.partials.window_orientation_lab', ['model' => $model])
                        @endslot
                        @isset($windowsTab)
                            @slot('tab' . $windowsTab)
                                @include('admin.hous-types.partials.windows', ['model' => $model])
                            @endslot
                        @endisset
                        @isset($windowsV2Tab)
                            @slot('tab' . $windowsV2Tab)
                                @include('admin.hous-types.partials.windows_v2_test', ['model' => $model])
                            @endslot
                        @endisset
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

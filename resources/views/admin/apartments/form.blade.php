@php($model = $apartment)
@php($finishingIds = $model->finishings()->pluck('finishings.id')->toArray())
@extends('admin.layouts.main')

{{--@push('title', __($sectionPath . '.title'))--}}

@section('content')
    <div class="row">
        <div class="col-12">
            <form method="POST" action="/admin/floor/{{ $model->floor_id }}/apartment/store{{ ($model->exists) ? '/'.$model->id : ''}}" accept-charset="UTF-8" class="card js-form js-form--slug js-form--back">
                @csrf
            <div class="card-header">
                <h3 class="card-title">
                    @if($model->exists)
                        Редактирование квартиры
                    @else
                        Создание квартиры
                    @endif

                </h3>
            </div>
            <div class="card-body">
                @php(Form::setModel($model))
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основные', 'Отделка', 'SEO'])
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText('title') }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSlug('slug', $model->slug, ['title'], $model->exists) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminBoolean('studio', $model->studio,  null, __('labels.studio'))}}
                                </div>
                                <div class="col">
                                    {{ Form::adminBoolean('custom_attributes[is_finished]', optional($model->custom_attributes)->is_finished, null, 'Завершено') }}
                                </div>
                                <div class="col">
                                    {{ Form::adminBoolean('charged_station', $model->charged_station,  null, __('Зарядная станция(для парковок)'))}}
                                </div>
                                <div class="col">
                                    {{ Form::adminNumber("rooms", $model->rooms, ['step' => 1], __('labels.roomsCt')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminNumber("square_value", $model->square_value, ['step' => 0.001], __('labels.square_value')) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSelect('status', $model->statuses()) }}
                                </div>
                            </div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminSelectMultiple('apartmentDecorations[]', $apartmentDecorations, $model->apartmentDecorations, null, 'Отделка') }}
								</div>
								<div class="col-6">
									{{ Form::adminSelectMultiple('apartmentTypes[]', $apartmentTypes, $model->apartmentTypes, null, 'Тип квартиры') }}
								</div>
								<div class="col-6">
									{{ Form::adminSelectMultiple('apartmentExtras[]', $apartmentExtras, $model->apartmentExtras, null, 'Не входит в стоимость') }}
								</div>
								<div class="col-6">
                                    {{ Form::adminSelect('window_view_id', ['' => 'Вид из окна'] + $windowViews, $model->window_view_id, null, 'Вид из окна') }}
							    </div>
                                <div class="col-6">
									{{ Form::adminText('custom_attributes[pantry]', optional($model->custom_attributes)->pantry, [], 'Кладовая м/кв') }}
								</div>
							</div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminSelectMultiple('purchaseTerms[]', $purchaseTerms, $model->purchaseTerms, null, 'Условия покупки') }}
								</div>
							</div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminText('custom_attributes[special_offer]', optional($model->custom_attributes)->special_offer, [], 'Спецпредложение') }}
								</div>
							</div>
                            <div class="row">
                                <div class="col-6">
                                   {{ Form::adminImages('images', $model->images, false) }}
                                </div>
                                <div class="col-6">
                                   {{ Form::adminImages('images', $model->compareImages, false, 'compare', null, __('labels.compare_image')) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                   {{ Form::adminImages('images', $model->cellarImages, false, 'cellar', null, 'Подвал (погреб)') }}
                                </div>
                                <div class="col-6">
                                   {{ Form::adminImages('images', $model->compassImages, false, 'compass', null, 'Компас') }}
                                </div>
                            </div>
							<div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->sliderImages, true, 'slider', '', 'Слайдер') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('ecrm_api_id') }}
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
                                    {{ Form::adminWysiwyg('custom_attributes[content]', optional($model->custom_attributes)->content, [], 'Контент') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[premium_content]', optional($model->custom_attributes)->premium_content, [], 'Премиум контент') }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminTextarea('svg_content') }}
                                </div>
                            </div>

{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                   {{ Form::adminImages('images', $model->secondLevels, false, 'second_level', [], __('labels.second_level')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminTextarea("custom_attributes[plan_text]", optional($model->custom_attributes)->plan_text, [], __('labels.plan_text')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminWysiwyg("custom_attributes[plan_under_text]", optional($model->custom_attributes)->plan_under_text, [], __('labels.plan_under_text')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        --}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminText("custom_attributes[title_tur_3d]", optional($model->custom_attributes)->title_tur_3d, [], __('labels.title_tur_3d')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminWysiwyg('custom_attributes[tur_3d]',  optional($model->custom_attributes)->tur_3d, [], __('labels.tur_3d')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
                        @endslot
                        @slot('tab1')

							@if($finishings->isNotEmpty())
								@foreach($finishings as $finishing)
									<label class="custom-control custom-checkbox">
										<input class="js-form__input custom-control-input" type="checkbox" name="finishings[]" id="studio_0" value="{{ $finishing->id }}" {{ in_array($finishing->id, $finishingIds) ? 'checked' : '' }}>
										<span class="custom-control-label">{{ $finishing->title }}</span>
									</label>
								@endforeach
							@endif
                        @endslot
                    @endcomponent
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="/admin/hous-types/{{ $model->hous_type_id }}/floor/{{ $model->floor_id }}/edit?tab=kvartiry" class="pjax js-back btn btn-default">
                    <i class="fe fe-chevron-left"></i>
                    Назад
                </a>
                @include('admin.partials.entity.form.submit')
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection

@php($model = $realtyType)

@extends('admin.layouts.main')

@push('title', __('sections.pages.title'))

@section('content')
    <div class="row">
        <div class="col-12">
            {!! Form::model($model, [
                'route' => [$routeName . '.store', $model], 
                'class' => 'card js-form js-form--slug js-form--back',
                'files' => true,
            ]) !!}
            <div class="card-header">
                <h3 class="card-title">
                    {{ __($sectionPath . '.' . ($model->exists ? 'edit' : 'add')) }}
                </h3>
            </div>
            <div class="card-body">
                <div class="mb-5">
                    @component('admin.partials.components.tabs')
                        @slot('header', ['Основное', 'Забота о комфорте', 'Ход строительства', 'Сценарии жизни', 'SEO','Генплан', 'Оповещения'])
                        
                        @slot('tab0')
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminText("title") }}
                                </div>
                                <div class="col">
                                    {{ Form::adminText("slug", $model->slug, "" {{--['disabled' => 'disabled']--}}, __('labels.slug')) }}
                                </div>
                            </div>
                            <div class="row">
                            	<div class="col-3">
                                    {{ Form::adminText("custom_attributes[title_singular]", optional($model->custom_attributes)->title_singular, [], 'Название в единственном числе') }}
                                </div>
                                <div class="col-3">
                                    {{ Form::adminText("custom_attributes[title_about]", optional($model->custom_attributes)->title_about, [], 'Название в предложном падеже') }}
                                </div>
                            </div>
                            

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[square_value]', optional($model->custom_attributes)->square_value, [], __('labels.status')) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[promo]", optional($model->custom_attributes)->promo, [], 'Акция') }}
                                </div>
                            </div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminSelectMultiple('purchaseTerms[]', $purchaseTerms, $model->purchaseTerms, null, 'Условия покупки') }}
								</div>
								<div class="col-6">
									{{ Form::adminBoolean('inherit_terms_to_apartments', $model->inherit_terms_to_apartments,  null, 'Наследовать преимущества на квартиры')}}
								</div>
							</div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminBoolean('hide_in_search', $model->hide_in_search,  null, 'Не участвуют в подборах')}}
								</div>
							</div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminBoolean('no_apartments', $model->no_apartments,  null, 'Нет квартир')}}
								</div>
							</div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminRadios('custom_attributes[show_list_first]', [true => 'Список', false => 'Карта'], $model->no_apartments,  null, 'Выводить объекты')}}
								</div>
							</div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText("custom_attributes[prev_desc]", optional($model->custom_attributes)->prev_desc, [], __('labels.prev_desc')) }}
                                </div>
                            </div>
							
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->mainImages, false) }}
                                </div>
                            </div>
                        	
                        	<div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->smallImages, false, 'small', '', 'Малое фото') }}
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->sliderImages, true, 'slider', '', 'Слайдер') }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->mobileSliderImages, true, 'mobile_slider', '', 'Мобильный слайдер') }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[short_content]', optional($model->custom_attributes)->short_content, [], __('labels.short_content')) }}
                                </div>
                                
                            </div>
                            <div class="row">
                            	<div class="col-3">
                                    {{ Form::adminTextarea('custom_attributes[content_title]', optional($model->custom_attributes)->content_title, [], 'Заголовок возле описания') }}
                                </div>
                                <div class="col-9">
                                    {{ Form::adminWysiwyg('custom_attributes[content]', optional($model->custom_attributes)->content, [], __('labels.content')) }}
                                </div>
							</div>
                            <div class="row">
                            	<div class="col-6">
                                    {{ Form::adminText('custom_attributes[button_title_3d]', optional($model->custom_attributes)->button_title_3d, [], 'Надпись на кнопке 3D тура') }}
                                </div>
                                <div class="col-6">
                                    {{ Form::adminText('custom_attributes[button_href_3d]', optional($model->custom_attributes)->button_href_3d, [], 'Ссылка на кнопке 3D тура') }}
                                </div>
							</div>
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[head_house_type]', optional($model->custom_attributes)->head_house_type, [], __('labels.head_house_type')) }}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    {{ Form::adminSelectMultiple('housTypes[]', $housTypes, $model->housTypes) }}
                                </div>
                                <div class="col">
                                    {{ Form::adminSelectMultiple('custom_attributes[hous_types_tour][]', $housTypes, $model->custom_attributes->hous_types_tour, [], 'Кнопка тур по котеджу') }}
                                </div>
                            </div>
							<div class="row">
								<div class="col-6">
									{{ Form::adminTextArea('custom_attributes[video_title]', optional($model->custom_attributes)->video_title, [], 'Надпись над видео') }}
								</div>
                                <div class="col-6">
									<div class="form-group js-form__wrapper">
										<label class="form-label js-form__input-label">Видео</label>
										@if($model->file)
											<div class="mb-2">
												Загружено: <a href="{{ $model->file->url }}" target="_blank">{{ $model->file->name }}</a>
											</div>
										@endif
										<input type="file" name="file">
									</div>
								</div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    {{ Form::adminText('installment_plan', $model->installment_plan, [], 'Надпись в пункте рассрочка') }}
                                </div>
                                <div class="col-6">
                                    {{ Form::adminText('credit', $model->credit, [], 'Надпись в пункте кредит') }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminBoolean('is_premium', $model->is_premium,  null, 'Премиум жилье')}}
                                </div>
                            </div>
                        @endslot
                        
                        @slot('tab1')
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[life_title]', optional($model->custom_attributes)->life_title, [], __('labels.title')) }}
                                </div>
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[life_content]', optional($model->custom_attributes)->life_content, [], __('labels.content')) }}
                                </div>
                                 <div class="col-12">
                                    {{ Form::adminTextArea('custom_attributes[life_btn_side_text]', optional($model->custom_attributes)->life_btn_side_text, [], 'Напись справа от кнопки') }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->lifeImages, true, 'life', '', 'Изображения') }}
                                </div>
                            </div>
                        @endslot
                        
                        @slot('tab2')
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminImages('images', $model->constructionProgressImages, true, 'construction_progress') }}
                                </div>
                            </div>
                        @endslot
                        
                        @slot('tab3')
                            <div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('scenario_title', $model->life_title, [], 'Заголовок для блока') }}
                                </div>
                                <div class="col-12">
                                    {{ Form::adminText('scenario_description', $model->scenario_description, [], 'Описание для блока') }}
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4>Сценарии жизни</h4>
                                        @if($model->exists)
                                            <a href="{{ route('admin.realty-types.add-scenario', $model->id) }}" 
                                               class="btn btn-primary btn-sm">
                                                + Добавить сценарий
                                            </a>
                                        @endif
                                    </div>
                                    
                                    <div id="life-scenarios-container">
                                        @if(isset($lifeScenarios) && $lifeScenarios->isNotEmpty())
                                            @foreach($lifeScenarios as $index => $scenario)
                                                <div class="card mb-3 life-scenario-item">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="form-label">Название</label>
                                                                    <input type="text" 
                                                                        name="life_scenarios[{{ $index }}][title]" 
                                                                        class="form-control" 
                                                                        value="{{ $scenario->title }}" 
                                                                        required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label class="form-label">Описание</label>
                                                                    <input type="text" 
                                                                        name="life_scenarios[{{ $index }}][description]" 
                                                                        class="form-control" 
                                                                        value="{{ $scenario->description }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label class="form-label">Активен</label>
                                                                    <div class="custom-control custom-switch">
                                                                        <input type="hidden" name="life_scenarios[{{ $index }}][is_active]" value="0">
                                                                        <input type="checkbox" 
                                                                            class="custom-control-input" 
                                                                            id="scenario_active_{{ $index }}" 
                                                                            name="life_scenarios[{{ $index }}][is_active]" 
                                                                            value="1"
                                                                            {{ $scenario->is_active ? 'checked' : '' }}>
                                                                        <label class="custom-control-label" for="scenario_active_{{ $index }}"></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <div class="form-group">
                                                                    <label class="form-label">&nbsp;</label>
                                                                    <a href="{{ route('admin.realty-types.delete-scenario', ['id' => $model->id, 'scenarioId' => $scenario->id]) }}" 
                                                                       class="btn btn-danger btn-sm form-control"
                                                                       onclick="return confirm('Удалить сценарий «{{ $scenario->title }}»?')">
                                                                        Удалить
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                {{ Form::adminImages('life_scenarios_images[' . $index . ']', $scenario->mainImages, false, 'main', '', 'Главное изображение') }}
                                                            </div>
                                                        </div>
                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                {{ Form::adminImages('life_scenarios_icon[' . $index . ']', $scenario->iconImages, false, 'icon', '', 'Иконка') }}
                                                            </div>
                                                        </div>
                                                        
                                                        <input type="hidden" name="life_scenarios[{{ $index }}][id]" value="{{ $scenario->id }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    
                                    <div id="life-scenarios-empty" style="{{ isset($lifeScenarios) && $lifeScenarios->isNotEmpty() ? 'display:none;' : '' }}" class="text-center text-muted py-4">
                                        <p>Нет добавленных сценариев</p>
                                    </div>
                                </div>
                            </div>
                        @endslot
                        
                        @slot('tab4')
                            <div class="row">
                                <div class="col-6">
                                    {{ Form::adminText('custom_attributes[genplan_polygon_bg]', optional($model->custom_attributes)->genplan_polygon_bg, [], 'Цвет полигона (#HEX)') }}
                                </div>
                            </div>
                        @endslot
                        
                        @slot('tab5')
                        	<div class="row">
                                <div class="col-12">
                                    {{ Form::adminText('custom_attributes[map_notif_title]', optional($model->custom_attributes)->map_notif_title, [], 'Заголовок') }}
                                </div>
							</div>
							<div class="row">
                                <div class="col-12">
                                    {{ Form::adminWysiwyg('custom_attributes[map_notif_content]', optional($model->custom_attributes)->map_notif_content, [], 'Текст') }}
                                </div>
							</div>
							<div class="row">
                                <div class="col-6">
                                    {{ Form::adminText('custom_attributes[map_notif_btn_title]', optional($model->custom_attributes)->map_notif_btn_title, [], 'Надпись на кнопке') }}
                                </div>
                                <div class="col-6">
                                    {{ Form::adminText('custom_attributes[map_notif_btn_link]', optional($model->custom_attributes)->map_notif_btn_link, [], 'Ссылка на кнопке') }}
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
@endsection
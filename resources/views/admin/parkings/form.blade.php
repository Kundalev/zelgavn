@php($model = $parking)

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
					@component('admin.partials.components.tabs')
						@slot('header', ['Основное', 'Схема паркинга', 'Уровни', "SEO"])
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
									{{ Form::adminText("custom_attributes[promo]", optional($model->custom_attributes)->promo, [], 'Акция') }}
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									{{ Form::adminText('ecrm_api_id') }}
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									{{ Form::adminImages('images', $model->images, false) }}
								</div>
							</div>

							@php($counter = 1)
							@foreach($model->custom_attributes->contents as $content)
								<div class="row js-remove-item">
									<div class="col-12">
										{{ Form::adminText("custom_attributes[contents][$counter][short_content]", $content['short_content'], [], __('labels.short_content')) }}
									</div>
									<div class="col-11">
										{{ Form::adminWysiwyg("custom_attributes[contents][$counter][content]", $content['content'], [], __('labels.content')) }}
									</div>
									<div class="col-1 mt-6">
										<button type="submit" class="btn btn-error js-btn-delete">
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</div>
								@php($counter++)
							@endforeach
							<button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">
								<i class="fa fa-plus"></i>
								Добавить описание
							</button>
							<div class="d-none js-clone-item">
								<div class="row js-remove-item">
									<div class="col-12">
										{{ Form::adminText('custom_attributes[contents][js-clone-counter][short_content]', null, [], __('labels.short_content')) }}
									</div>
									<div class="col-11">
										{{ Form::adminWysiwyg('custom_attributes[contents][js-clone-counter][content]', null, [], __('labels.content')) }}
									</div>
									<div class="col-1 mt-6">
										<button type="submit" class="btn btn-error js-btn-delete">
											<i class="fa fa-trash"></i>
										</button>
									</div>
								</div>
							</div>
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
									{{ Form::adminImages('images', $model->images, false, 'hint') }}
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									{{ Form::adminImages('images', $model->images, false, 'svg', [], 'Фон под этажами') }}
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									{{ Form::adminTextarea('custom_attributes[svg_content]',  optional($model->custom_attributes)->svg_content, [], __('labels.svg_content')) }}
								</div>
							</div>
{{--                            @php($counter = 1)--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminImages('images', $model->images, false, 'hint') }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminImages('images', $model->images, false, 'svg') }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-12">--}}
{{--                                    {{ Form::adminTextarea('custom_attributes[svg_content]',  optional($model->custom_attributes)->svg_content, [], __('labels.svg_content')) }}--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            @foreach($model->schemas as $schema)--}}
{{--                                <div class="js-remove-item">--}}
{{--                                    <div class="row ">--}}
{{--                                        <input type="hidden" name="{{ "schema[$counter][id]" }}"--}}
{{--                                               value="{{ $schema->id }}">--}}
{{--                                        <div class="col-9">--}}
{{--                                            {{ Form::adminText("schema[$counter][custom_attributes][title]", $schema->custom_attributes->title, [], __('labels.title')) }}--}}
{{--                                        </div>--}}
{{--                                        <div class="col-3 mt-6">--}}
{{--                                            <button type="button" class="btn btn-error js-btn-delete">--}}
{{--                                                Удалить схему <i class="fa fa-trash"></i>--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-6">--}}
{{--                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_name]", $schema->custom_attributes->full_square_name, [], __('labels.full_square_name')) }}--}}
{{--                                        </div>--}}

{{--                                        <div class="col-6">--}}
{{--                                            {{ Form::adminText("schema[$counter][custom_attributes][full_square_value]", $schema->custom_attributes->full_square_value, [], __('labels.full_square_value')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <ul class="list-unstyled  js-sortable" data-link="none">--}}
{{--                                        @foreach($schema->custom_attributes->square_items as $text => $link)--}}

{{--                                            <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                                <div class="row">--}}
{{--                                                    <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                        <i class="fe fe-align-justify"></i>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-5">--}}
{{--                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", $text, [], __('labels.square_name')) }}--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-4">--}}
{{--                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", $link, [], __('labels.square_value')) }}--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-1 mt-6">--}}
{{--                                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                            <i class="fa fa-trash"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </li>--}}
{{--                                        @endforeach--}}
{{--                                        <button type="button" class="btn btn-warning js-btn-clone"--}}
{{--                                                data-counter="{{ $counter }}">--}}
{{--                                            <i class="fa fa-plus"></i>--}}
{{--                                            Добавить--}}
{{--                                        </button>--}}
{{--                                        <div class="d-none js-clone-item">--}}
{{--                                            <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                                <div class="row">--}}
{{--                                                    <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                        <i class="fe fe-align-justify"></i>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-5">--}}
{{--                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][text][]", null, [], __('labels.square_name')) }}--}}
{{--                                                    </div>--}}

{{--                                                    <div class="col-5">--}}
{{--                                                        {{ Form::adminText("schema[$counter][custom_attributes][square_items][link][]", null, [], __('labels.square_value')) }}--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-1 mt-6">--}}
{{--                                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                            <i class="fa fa-trash"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </li>--}}
{{--                                        </div>--}}
{{--                                    </ul>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-12">--}}
{{--                                            {{ Form::adminImages("schema[$counter][images]", $schema->mainSvgImage, true, null, null, __('labels.image')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-12">--}}
{{--                                            {{ Form::adminImages("schema[$counter][svg_image]", $schema->sliderImages, true, 'svg', null, __('labels.image')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <ul class="list-unstyled  js-sortable" data-link="none">--}}
{{--                                        @foreach($schema->custom_attributes->svg_content_apartment as $key => $text)--}}

{{--                                            <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                                <div class="row">--}}
{{--                                                    <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                        <i class="fe fe-align-justify"></i>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-10">--}}
{{--                                                        {{ Form::adminTextarea("schema[$counter][custom_attributes][svg_content_apartment][text][]", $text, [], __('labels.code_outline_apartment')) }}--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-1 mt-6">--}}
{{--                                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                            <i class="fa fa-trash"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </li>--}}
{{--                                        @endforeach--}}
{{--                                        <button type="button" class="btn btn-warning js-btn-clone"--}}
{{--                                                data-counter="{{ $counter }}">--}}
{{--                                            <i class="fa fa-plus"></i>--}}
{{--                                            Добавить--}}
{{--                                        </button>--}}
{{--                                        <div class="d-none js-clone-item">--}}
{{--                                            <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                                <div class="row">--}}
{{--                                                    <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                        <i class="fe fe-align-justify"></i>--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-10">--}}
{{--                                                        {{ Form::adminTextarea("schema[$counter][custom_attributes][svg_content_apartment][text][]", null, [], __('labels.code_outline_apartment')) }}--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-1 mt-6">--}}
{{--                                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                            <i class="fa fa-trash"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </li>--}}
{{--                                        </div>--}}
{{--                                    </ul>--}}
{{--                                </div>--}}
{{--                                @php($counter++)--}}
{{--                            @endforeach--}}
{{--                            <button type="button" class="btn btn-success js-btn-clone" data-counter="{{ $counter }}">--}}
{{--                                <i class="fa fa-plus"></i>--}}
{{--                                Добавить cхему--}}
{{--                            </button>--}}
{{--                            <div class="d-none js-clone-item">--}}
{{--                                <div class="js-remove-item">--}}
{{--                                    <div class="row ">--}}
{{--                                        <div class="col-9">--}}
{{--                                            {{ Form::adminText("schema[js-clone-counter][custom_attributes][title]", null, [], __('labels.title')) }}--}}
{{--                                        </div>--}}
{{--                                        <div class="col-3 mt-6">--}}
{{--                                            <button type="button" class="btn btn-error js-btn-delete">--}}
{{--                                                Удалить схему <i class="fa fa-trash"></i>--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-6">--}}
{{--                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_name]', 'Общая площадь', [], __('labels.full_square_name')) }}--}}
{{--                                        </div>--}}

{{--                                        <div class="col-5">--}}
{{--                                            {{ Form::adminText('schema[js-clone-counter][custom_attributes][full_square_value]', null, [], __('labels.full_square_value')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <button type="button" class="btn btn-warning js-btn-clone">--}}
{{--                                        <i class="fa fa-plus"></i>--}}
{{--                                        Добавить--}}
{{--                                    </button>--}}
{{--                                    <div class="d-none js-clone-item">--}}
{{--                                        <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                    <i class="fe fe-align-justify"></i>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-5">--}}
{{--                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][text][]', null, [], __('labels.square_name')) }}--}}
{{--                                                </div>--}}

{{--                                                <div class="col-5">--}}
{{--                                                    {{ Form::adminText('schema[js-clone-counter][custom_attributes][square_items][link][]', null, [], __('labels.square_value')) }}--}}
{{--                                                </div>--}}
{{--                                                <div class="col-1 mt-6">--}}
{{--                                                    <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                        <i class="fa fa-trash"></i>--}}
{{--                                                    </button>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </li>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-12">--}}
{{--                                            {{ Form::adminImages('schema[js-clone-counter][images]', new \App\Models\Image\Image(), false, null, null, __('labels.image')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="col-12">--}}
{{--                                            {{ Form::adminImages("schema[js-clone-counter][svg_image]", new \App\Models\Image\Image(), true, 'svg', null, __('labels.image')) }}--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                    <button type="button" class="btn btn-warning js-btn-clone">--}}
{{--                                        <i class="fa fa-plus"></i>--}}
{{--                                        Добавить--}}
{{--                                    </button>--}}
{{--                                    <div class="d-none js-clone-item">--}}
{{--                                        <li class="order__item js-sortable__item js-remove-item" data-id="">--}}
{{--                                            <div class="row">--}}
{{--                                                <div class="order__item-content__icon js-sortable__handle mt-5">--}}
{{--                                                    <i class="fe fe-align-justify"></i>--}}
{{--                                                    <div class="col-10">--}}
{{--                                                        {{ Form::adminTextarea("schema[js-clone-counter][custom_attributes][svg_content_apartment][text][]", null, [], __('labels.code_outline_apartment')) }}--}}
{{--                                                    </div>--}}
{{--                                                    <div class="col-1 mt-6">--}}
{{--                                                        <button type="submit" class="btn btn-error js-btn-delete">--}}
{{--                                                            <i class="fa fa-trash"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </li>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
						@endslot
						@slot('tab2')
							@if(!$model->exists)
						        <p>Перед добавлением уровней необходимо сохранить паркинг</p>
							@else
								<div class="card">
									<div class="card-status bg-blue"></div>
									<div class="card-header">
										<div class="row justify-content-between d-flex flex-grow-1">
											<div class="col">
												<h3 class="card-title">
													<div class="tag tag-primary tag-upper">Уровни</div>
												</h3>
											</div>
											<div class="col text-right">
												<a class="btn btn-sm btn-success" href="{{ route('admin.parking-levels.add', ['parking_id' => $model->id]) }}">
													<i class="fe fe-plus"></i>
													Добавить уровень
												</a>
											</div>
										</div>
									</div>
                                    @php($parkingLevels = $model->parkingLevels()->orderBy('id')->get())
                                    @if(!$parkingLevels->isEmpty())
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
                                                @foreach($parkingLevels as $parkingLevel)
                                                    <tr class="js-fast__wrapper" data-fast-link="#">
                                                        <td class="text-center">
                                                            <div class="small text-muted">{{ $parkingLevel->id }}</div>
                                                        </td>
                                                        <td>
                                                            <div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
                                                                <a href="{{ route('admin.parking-levels.edit', ['parking_id' => $model->id, 'level_id' => $parkingLevel->id]) }}">
                                                                    {{ $parkingLevel->title }}
                                                                </a>
                                                            </div>
                                                        </td>
        
                                                        <td>
                                                            <div class="small text-muted">{{ $parkingLevel->created_at->format('d.m.Y H:i') }}</div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="item-action text-right">
                                                                <a href="{{ route('admin.parking-levels.edit', ['parking_id' => $model->id, 'level_id' => $parkingLevel->id]) }}" class="ml-2" data-toggle="tooltip" title="" data-original-title="Редактировать">
                                                                    <i class="fe fe-edit-2"></i>
                                                                </a>
                                                                <a href="{{ route('admin.parking-levels.delete', ['parking_id' => $model->id, 'level_id' => $parkingLevel->id]) }}" class="ml-2 js-confirm-delete" data-toggle="tooltip" title="" data-original-title="Удалить">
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
                                            <p>Уровней нет</p>
                                        </div>
                                    @endif
							    </div>
                            @endif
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

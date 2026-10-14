@php($model = $finishing)
@extends('admin.partials.entity.form')


@section('form')
    @php(Form::setModel($model))

	<div class="mb-5">
		@component('admin.partials.components.tabs')
			@slot('header', ['Основные', 'Контент', 'Отделка', 'Варианты', 'SEO'])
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
						<label for="apartment_decoration_id">Родительская отделка</label>
						<select name="apartment_decoration_id" id="apartment_decoration_id" class="form-control select2">
							<option value="">Без типа</option>
							@foreach($apartmentDecorations as $decoration)
								<option value="{{ $decoration->id }}" {{ $model->apartment_decoration_id == $decoration->id ? 'selected' : '' }}>
									{{ $decoration->title }}
								</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminText("custom_attributes[description]", optional($model->custom_attributes)->description, [], 'Краткое описание') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->previews, false, 'preview', null, 'Превью') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->sliderImages, true, 'slider', null, 'Изображение в слайдер') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->galleryImages, true, 'gallery', '', 'Галерея внизу страницы, нужно четное количество фото, иначе последнее будет скрыто на выводе') }}
					</div>
				</div>
				<div class="row">
					@for ($i = 0; $i < 4; $i++)
						<div class="col-4">
							<div class="row">
								<div class="col-6">
									{{ Form::adminText("custom_attributes[links_3d][{$i}][title]", optional(optional($model->custom_attributes)->links_3d)[$i]['title'] ?? null, [],
								 'Название №' . $i + 1) }}
								</div>
								<div class="col-6">
									{{ Form::adminText("custom_attributes[links_3d][{$i}][link]", optional(optional($model->custom_attributes)->links_3d)[$i]['link'] ?? null, [],
									'Ссылка на 3D тур №' . $i + 1) }}
								</div>
							</div>
						</div>
					@endfor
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
			@endslot
			@slot('tab1')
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
					<div class="col-12">
						{{ Form::adminWysiwyg('custom_attributes[content_first]',  optional($model->custom_attributes)->content_first, [], 'Контент') }}
					</div>
				</div>
				<hr>
				<label class="form-label js-form__input-label">Тригеры</label>
				<div class="row">
					<div class="col-12">
						{{ Form::adminText("custom_attributes[triggers_title]", optional($model->custom_attributes)->triggers_title, [], 'Заголовок') }}
					</div>

					<div class="col-12">
					<label class="form-label js-form__input-label">Позиции</label>
					<div class="row">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="col-4">
                                <div class="row">
                                    <div class="col-4">
                                        {{ Form::adminText("custom_attributes[stats][{$i}][value]", optional(optional($model->custom_attributes)->stats)[$i]['value'] ?? null, [], 'Значение №' . ($i + 1)) }}
                                    </div>
                                    <div class="col-8">
                                        {{ Form::adminText("custom_attributes[stats][{$i}][title]", optional(optional($model->custom_attributes)->stats)[$i]['title'] ?? null, [], 'Заголовок №' . ($i + 1)) }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        {{ Form::adminTextarea("custom_attributes[stats][{$i}][text]", optional(optional($model->custom_attributes)->stats)[$i]['text'] ?? null, [], 'Текст №' . ($i + 1)) }}
                                    </div>
                                </div>
                            </div>
                        @endfor
					</div>
					</div>
				</div>

			@endslot
			@slot('tab2')
				<div class="row mb-2">
					<div class="col-4">
						<div class="custom-file fabric-image-input-wrap">
							{{ Form::adminImages('images', $model->finishings, false, 'finishing', null, 'Изображение отделки') }}
						</div>
					</div>
					<div class="col-4">
						<div class="custom-file fabric-image-input-wrap">
							{{ Form::adminText("custom_attributes[finishings_title]", optional($model->custom_attributes)->finishings_title, [], 'Заголовок') }}
						</div>
					</div>
				</div>
				<div class="row mt-7">
					<div class="col-12">
						<div class="row">
							<div class="col-4">
								<div class="js-fabric-canvas-wrap">
									<canvas id="fabricCanvas" width="400" height="400" data-src="{{ optional($model->finishing)->getUrl('index') }}"></canvas>
								</div>
							</div>
							<div class="col-7">
								<div class="row">
									<div class="col-2">
										<label class="form-label">Активность</label>
									</div>
									<div class="col-6">
										<label class="form-label">Текст</label>
									</div>
								</div>
								<div class="js-map-point-rows-wrap">
									@if($model->points)
										@foreach($model->points as $key => $point)
											<label for="radio_ip_{{ $key }}" class="row js-row-item mb-2" data-row="{{ $key }}">
												<div class="col-2">
													<div class="custom-control custom-radio custom-control-inline mr-0 mt-2">
														<input id="radio_ip_{{ $key }}" class="custom-control-input js-image-point-radio" name="active" type="radio" value="1" data-row="{{ $key }}">
														<span class="custom-control-label">Да</span>
													</div>
												</div>
												<div class="col-6">
													<textarea class="form-control" name="points[{{ $key }}][text]">{{ $point['text'] }}</textarea>
													<input type="hidden" name="points[{{ $key }}][left]" value="{{ $point['left'] }}"/>
													<input type="hidden" name="points[{{ $key }}][top]" value="{{ $point['top'] }}"/>
												</div>
												<div class="col-1">
													<button data-row="{{ $key }}" type="button" class="btn btn-danger js-remove-image-point-btn">
														<i class="fa fa-trash"></i>
													</button>
												</div>
											</label>
										@endforeach
									@endif
								</div>

							</div>
							<div class="col-1">
								<button type="button" class="btn btn-success js-add-image-point-row">
									<i class="fa fa-plus"></i>
								</button>
							</div>
						</div>

						<template id="imagePointRow">
							<label for="radio_ip_::INDEX::" class="row js-row-item mb-2" data-row="::INDEX::">
								<div class="col-2">
									<div class="custom-control custom-radio custom-control-inline mr-0 mt-2">
										<input id="radio_ip_::INDEX::" class="custom-control-input js-image-point-radio" name="active" type="radio" value="1" data-row="::INDEX::">
										<span class="custom-control-label">Да</span>
									</div>
								</div>
								<div class="col-6">
									<textarea class="form-control" name="points[::INDEX::][text]"></textarea>
									<input type="hidden" name="points[::INDEX::][left]"/>
									<input type="hidden" name="points[::INDEX::][top]"/>
								</div>
								<div class="col-1">
									<button data-row="::INDEX::" type="button" class="btn btn-danger js-remove-image-point-btn">
										<i class="fa fa-trash"></i>
									</button>
								</div>
							</label>
						</template>

						<script>
							var imagePoints = @json($model->points);
						</script>
					</div>
				</div>
			@endslot
			@slot('tab3')
				<input type="hidden" name="finishing_blocks_present" value="1">
				@if($model->exists)
					<div class="row">
						<div class="col-12" style="text-align: end;">
							<button type="button" class="btn btn-success mt-2 js-add-finishing-block-btn">
								<i class="fa fa-plus"></i>
								Добавить блок
							</button>
						</div>
					</div>
					<div class="js-variants-blocks-wrap">
						@if(optional($model->custom_attributes)->finishing_blocks)
							@foreach($model->custom_attributes->finishing_blocks as $blockIndex => $block)
								<div class="col-6 finishing-block" data-index="{{ $blockIndex }}">
									<button type="button" class="btn drag-btn">
										<i class="fa fa-arrows-alt"></i>
									</button>
									<div class="row">
										<div class="col-12">{{ Form::adminText("custom_attributes[finishing_blocks][".$blockIndex."][title]", null, [], 'Заголовок блока') }}</div>
									</div>
									<div class="js-variants-block-rows-wrap">
										@if($block['rows'])
											@foreach($block['rows'] as $rowIndex => $row)
												<div class="row js-finishing-block-row">
													<div class="col-12">{{ Form::adminText("custom_attributes[finishing_blocks][".$blockIndex."][rows][".$rowIndex."][title]", null, [], 'Заголовок контента') }}</div>
													<div class="col-12">{{ Form::adminImages("fb[".$blockIndex."][".$rowIndex."]", $row['image_id'] ? \App\Models\Image\Image::where('id', $row['image_id'])->get() : collect(), false, 'finishingBlock', null, 'Изображение') }}</div>
													<div class="col-12">
														{{ Form::adminTextarea("custom_attributes[finishing_blocks][".$blockIndex."][rows][".$rowIndex."][text]", null, [], 'Текст') }}
													</div>
												</div>
											@endforeach
										@endif
									</div>
									<div style="display: flex;justify-content: space-between">
										<button type="button" class="btn btn-red mt-2 js-remove-finishing-block-btn">
											Удалить блок
										</button>
										<button type="button" class="btn btn-success mt-2 js-add-finishing-block-row-btn">
											<i class="fa fa-plus"></i>
										</button>
									</div>
								</div>
							@endforeach
						@endif
					</div>

					<template id="variantsBlock">
						<div class="col-6 finishing-block" data-index="::INDEX::">
							<button type="button" class="btn drag-btn">
								<i class="fa fa-arrows-alt"></i>
							</button>
							<div class="row">
								<div class="col-12">{{ Form::adminText("custom_attributes[finishing_blocks][::INDEX::][title]", null, [], 'Заголовок блока') }}</div>
							</div>
							<div class="js-variants-block-rows-wrap">

							</div>
							<div style="display: flex;justify-content: space-between">
								<button type="button" class="btn btn-red mt-2 js-remove-finishing-block-btn">
									Удалить блок
								</button>
								<button type="button" class="btn btn-success mt-2 js-add-finishing-block-row-btn">
									<i class="fa fa-plus"></i>
								</button>
							</div>
						</div>
					</template>
					<template id="variantsBlockRow">
						<div class="row js-finishing-block-row">
							<div class="col-12">{{ Form::adminText("custom_attributes[finishing_blocks][::INDEX::][rows][::ROW_INDEX::][title]", null, [], 'Заголовок') }}</div>
							<div class="col-12">{{ Form::adminImages('fb[::INDEX::][::ROW_INDEX::]', collect(), false, 'finishingBlock', null, 'Изображение') }}</div>
							<div class="col-12">
								{{ Form::adminTextarea("custom_attributes[finishing_blocks][::INDEX::][rows][::ROW_INDEX::][text]", null, [], 'Текст') }}
							</div>
						</div>
					</template>
				@else
					<p>Перед заполнением этого раздела необходимо сохранить страницу</p>
				@endif
			@endslot
		@endcomponent
	</div>
@endsection

@push('scripts')
	<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.2.4/fabric.min.js"></script>
	<script src="{{ timed_asset('/assets/admin/js/image_points.js') }}"></script>
	<script src="{{ timed_asset('/assets/admin/js/sortable.js') }}"></script>
@endpush

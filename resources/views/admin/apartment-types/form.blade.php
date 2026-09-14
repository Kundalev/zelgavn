@php($model = $apartmentType)
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))

    <div class="mb-5">
        @component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'Преимущества', 'Последний блок с домом', 'SEO'])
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
                    <div class="col-6">
                        {{ Form::adminText('short_title', $model->short_title, null, 'Краткое название') }}
                    </div>
                </div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->iconImages, false, 'icons', '', 'Иконка') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->previewImages, false, 'preview', '', 'Превью') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->mainImages, false, 'main', '', 'Основное фото, шапка') }}
					</div>
				</div>
				
                <div class="row">
                    <div class="col">
                        {{ Form::adminText('short_content') }}
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        {{ Form::adminWysiwyg('content') }}
                    </div>
                </div>
                <div class="row">
					<div class="col-6">
						{{ Form::adminSelectMultiple('purchaseTerms[]', $purchaseTerms, $model->purchaseTerms, null, 'Условия покупки') }}
					</div>
				</div>
                <div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->galleryImages, true, 'gallery', '', 'Галерея после контента, нужно четное количество фото, иначе последее будет скрыто на выводе') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminBoolean('is_show_block', $model->is_show_block,  null, 'Отображать развернутю информацию')}}
					</div>
				</div>
            @endslot
			@slot('tab1')
				<div class="row">
					<div class="col-6">
						{{ Form::adminText('custom_attributes[advantages_title]', optional($model->custom_attributes)->advantages_title, [], 'Заголовок') }}
					</div>
				</div>
				@php($counter = 1)
				@foreach($model->custom_attributes->advantages as $advantage)
					<div class="row js-remove-item">
						<div class="col-4">
							{{ Form::adminText("custom_attributes[advantages][$counter][short_content]", $advantage['short_content'], [], __('labels.short_content')) }}
						</div>
						<div class="col-7">
							{{ Form::adminTextarea("custom_attributes[advantages][$counter][content]", $advantage['content'], [], __('labels.content')) }}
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
						<div class="col-4">
							{{ Form::adminText('custom_attributes[advantages][js-clone-counter][short_content]', null, [], __('labels.short_content')) }}
						</div>
						<div class="col-7">
							{{ Form::adminTextarea('custom_attributes[advantages][js-clone-counter][content]', null, [], __('labels.content')) }}
						</div>
						<div class="col-1 mt-6">
							<button type="submit" class="btn btn-error js-btn-delete">
								<i class="fa fa-trash"></i>
							</button>
						</div>
					</div>
				</div>
			@endslot
			
			@slot('tab2')
				<div class="row">
					<div class="col-6">
						{{ Form::adminText('custom_attributes[house_title]', optional($model->custom_attributes)->house_title, [], 'Заголовок') }}
					</div>
					<div class="col-6">
						{{ Form::adminText('custom_attributes[house_link]', optional($model->custom_attributes)->house_link, [], 'Ссылка на кнопке') }}
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						{{ Form::adminImages('images', $model->houseImages, false, 'house', '', 'Изображение') }}
					</div>
				</div>
            @endslot
        @endcomponent
    </div>
@endsection

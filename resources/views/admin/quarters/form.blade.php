@php($model = $quarter)
@php($routeName = 'admin.map.quarters')
@extends('admin.partials.entity.form')

@section('form')
    @php(Form::setModel($model))
	<div class="mb-5">
		@component('admin.partials.components.tabs')
            @slot('header', ['Основные', 'Описание квартала'])
            @slot('tab0')
            <div class="row">
				<div class="col">
					{{ Form::adminText('type_title', $quarter->type_title, null, 'Заголовок') }}
				</div>
				<div class="col">
					{{ Form::adminText('title', $quarter->title, null, 'Название') }}
				</div>
    		</div>
			<div class="row mb-5">
				<div class="col-12">
					<div id="admin-map" data-quarters="true"></div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					{{ Form::adminSelectMultiple('houseTypes[]', $houseTypes, $model->houseTypes, null, 'Дома которые относятся к этому кварталу') }}
				</div>
			</div>
			<div class="row mb-5">
				<div class="col-12">
					{{ Form::adminImages('images', collect([$quarter->mapImage])->filter(), false, 'map', null, 'Изображение квартала для карты') }}
				</div>
			</div>
			<input type="hidden" class="js-polygon-json-input" name="polygon_json" value="{{ $model->polygon_json }}">
            @endslot
			@slot('tab1')
			<div class="row">
				<div class="col">
					{{ Form::adminText('desc_title', $quarter->desc_title, null, 'Заголовок') }}
				</div>
				<div class="col">
					{{ Form::adminWysiwyg('desc_content') }}
				</div>
                <div class="col-12">
                   {{ Form::adminImages('images', $model->images, false) }}
                </div>
				<div class="col">
					{{ Form::adminText('button_text', $quarter->button_text, null, 'Текст на кнопке') }}
				</div>
				<div class="col">
					{{ Form::adminText('button_href', $quarter->button_href, null, 'Ссылка на кнопке') }}
				</div>
    		</div>
			@endslot
		@endcomponent
	</div>	
@endsection

@push('scripts')
	<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
	<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

	<script src="{{ timed_asset('/assets/admin/js/map.js') }}"></script>
@endpush
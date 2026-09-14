<div class="form-block form-block_bottom-border form-block_margins green-bg horizontal-search-form-wrap">
	<div class="container">
		<form class="form-wrap js-horizontal-search-form" action="{{ route('index.realty.search.index') }}" method="GET">
			<span class="form-wrap__title form-wrap__title_lg">{{ empty($form_title) ? 'Подобрать свободную квартиру' : $form_title }}</span>
			<div class="form-wrap__row form-wrap__inline-row">
				@if(empty($without_realty) || !$without_realty)
					<div class="form-wrap__col-auto">
						<div class="form-wrap__label">Тип дома</div>
						<div class="radio-btns-list">
							@if($inputs['realtyTypes'])
								@foreach($inputs['realtyTypes'] as $it)
									<label for="type_{{ $it['id'] }}" class="custom-radio radio-btns-list__item" data-hf-label="{{ $it['name'] }}">
										<input class="custom-radio__input" type="radio" id="type_{{ $it['id'] }}" name="{{ $it['name'] }}" value="{{ $it['value'] }}">
										<span class="custom-radio__title">
											<img src="/img/check-sm.svg" class="custom-radio__icon">
											{{ $it['title'] }}
										</span>
									</label>
								@endforeach
							@endif
						</div>
					</div>
				@endif
				@if($inputs['floors'])
					<div class="form-wrap__col-auto" data-floors-filter="true">
						<div class="form-wrap__label">Этаж дома</div>
						<div class="radio-btns-list">
							@foreach($inputs['floors'] as $it)
								 <label for="floor_{{ $it['id'] }}" class="custom-radio custom-radio_checkbox radio-btns-list__item" data-hf-label="{{ $it['name'] }}">
									<input class="custom-radio__input" type="checkbox" id="floor_{{ $it['id'] }}" name="{{ $it['name'] }}" value="{{ $it['value'] }}">
									<span class="custom-radio__title">{{ $it['title'] }}</span>
								</label>
							@endforeach
						</div>
					</div>
				@endif
			</div>
			<div class="form-wrap__inline-row form-wrap__inline-row_align-fs">
				@if($inputs['rooms'])
					<div class="form-wrap__col">
						<div class="form-wrap__label">Количество комнат</div>
						<div class="checkbox-list">
							@foreach($inputs['rooms'] as $it)
								<label for="room_{{ $it['id'] }}" class="custom-checkbox checkbox-list__item {{ $it['name'] == 'studio' ? 'wide' : '' }}" data-hf-label="{{ $it['name'] }}">
									<input class="custom-checkbox__input" type="checkbox" id="room_{{ $it['id'] }}" name="{{ $it['name'] }}" value="{{ $it['value'] }}">
									<span class="custom-checkbox__title">{{ $it['title'] }}</span>
								</label>
							@endforeach
						</div>
					</div>
				@endif
				<div class="form-wrap__col">
					<div class="form-wrap__label">Площадь, м²</div>
					<div class="range-slider">
						<input type="text" class="js-input-range" data-min="{{ $inputs['minSquare'] }}" data-max="{{ $inputs['maxSquare'] }}" data-field="square" data-grid="false" data-type="double" value=""/>
						<input type="text" hidden class="js-input-min" value="{{ $inputs['minSquare'] }}" name="min_square">
						<input type="text" hidden class="js-input-max" value="{{ $inputs['maxSquare'] }}" name="max_square">
					</div>
					<div class="form-wrap__label">Цена, $</div>
					<div class="range-slider">
						<input type="text" class="js-input-range" data-min="{{ $inputs['minPrice'] }}" data-max="{{ $inputs['maxPrice'] }}" data-field="price" data-grid="false" data-type="double" value=""/>
						<input type="text" hidden class="js-input-min" value="{{ $inputs['minPrice'] }}" name="min_price">
						<input type="text" hidden class="js-input-max" value="{{ $inputs['maxPrice'] }}" name="max_price">
					</div>
				</div>
				<div class="form-wrap__col">
					<div class="row sm-pad buttons-row">
						<div class="col-6">
							<button type="reset" class="btn-border btn-md btn-full-w">Сбросить</button>
						</div>
						<div class="col-6">
							<button type="submit" class="btn-green btn-md btn-full-w">Найти</button>
						</div>
					</div>
				</div>
			</div>
			@if(!empty($hous_type_id))
				<input type="hidden" name="hous_type_id" value="{{ $hous_type_id }}">
			@endif
		</form>
	</div>
</div>

@push('before_scripts')
	<script> var horizontalSearchDataJson = {!! $jsonJsData !!}</script>
@endpush
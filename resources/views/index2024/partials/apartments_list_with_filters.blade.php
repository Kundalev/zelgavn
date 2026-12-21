@if($apartments->isNotEmpty())
	<section class="b-s-housing-list" id="apartmentsListWithFilters">
		@if(empty($wide))
			<div class="l-container-fix-r">
		@endif
				<span class="b-label-title b-label-title_dust">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Наши предложения</span>
				</span>
				<span class="b-title-big-2 b-title-big-2_content text-dust">Варианты <br><span class="text-dark-gray">планировок</span></span>
				<form class="b-form b-form_content js-apartment-type-form">
					<div class="b-form__grid b-s-filter__grid">
						<div class="b-form__col">
							@if($filtersData['rooms'] || $filtersData['hasStudio'])
								<label class="b-label">Количество комнат</label>
								<div class="b-row-checkboxes">
									@if($filtersData['hasStudio'])
										<div class="b-checkbox-custom">
											<input class="b-checkbox-custom__input" type="checkbox" id="room_0" name="studio" value="1"/>
											<label class="b-checkbox-custom__label" for="room_0">Студия
											</label>
										</div>
									@endif
									@if($filtersData['rooms'])
										@foreach($filtersData['rooms'] as $room)
											<div class="b-checkbox-custom">
												<input class="b-checkbox-custom__input" type="checkbox" id="room_{{ $room }}" name="rooms[]" value="{{ $room }}"/>
												<label class="b-checkbox-custom__label" for="room_{{ $room }}">{{ $room }}</label>
											</div>
										@endforeach
									@endif
								</div>
							@endif
						</div>

						<div class="b-form__col">
							@if($filtersData['decorations']->isNotEmpty())
								<label class="b-label">Отделка</label>
								<select class="b-select b-select_custom" name="decoration_id">
									<option value="0">Не имеет значения</option>
									@foreach($filtersData['decorations'] as $decoration)
										<option value="{{ $decoration->id }}">{{ $decoration->title }}</option>
									@endforeach
								</select>
							@endif
						</div>

						<div class="b-form__col">
							<label class="b-label">Площадь, м.кв.</label>
							<div class="b-range" data-min="{{ $filtersData['square']['min'] }}" data-max="{{ $filtersData['square']['max'] }}" data-min-start="{{ $filtersData['square']['min'] }}" data-max-start="{{ $filtersData['square']['max'] }}" data-range="true">
								<div data-range-slide="true"></div>
								<div class="b-range__content">
									<div class="b-range__label">
										<input class="b-input" data-range="input_1" data-default="0" readonly="readonly" type="text" name="square_min"/>
										<span class="b-range__text" data-range="text_1">{{ $filtersData['square']['min'] }}</span>
									</div>
									<div class="b-range__label">
										<input class="b-input" data-range="input_2"  data-default="1000" readonly="readonly" type="text" name="square_max"/>
										<span class="b-range__text" data-range="text_2">{{ $filtersData['square']['max'] }}</span>
									</div>
								</div>
							</div>
						</div>

						@if($filtersData['hasVisiblePrices'])
						<div class="b-form__col">
							<label class="b-label">Стоимость квартиры</label>
							<div class="b-range" data-min="{{ $filtersData['price']['min'] }}" data-max="{{ $filtersData['price']['max'] }}" data-min-start="{{ $filtersData['price']['min'] }}" data-max-start="{{ $filtersData['price']['max'] }}" data-range="true">
								<div data-range-slide="true"></div>
								<div class="b-range__content">
									<div class="b-range__label">
										<input class="b-input" data-range="input_1" data-default="{{ $filtersData['price']['min'] }}" readonly="readonly" type="text" name="price_min"/>
										<span class="b-range__text" data-range="text_1">{{ number_format($filtersData['price']['min'], 0, '.', ',') }}</span>
									</div>
									<div class="b-range__label">
										<input class="b-input" data-range="input_2" data-default="{{ $filtersData['price']['max'] }}" readonly="readonly" type="text" name="price_max"/>
										<span class="b-range__text" data-range="text_2">{{ number_format($filtersData['price']['max'], 0, '.', ',') }}</span>
									</div>
								</div>
							</div>
						</div>
						@else
						<div class="b-form__col">
							<label class="b-label">Стоимость квартиры</label>
							@include('index2024.partials.unavailable-price-range')
						</div>
						@endif
					</div>
	{{--					<div class="b-btns-row b-s-filter__btns">--}}
	{{--						<button class="b-btn b-btn_lg b-btn_transparent b-btn_lg-pad js-apartment-type-form-reset" type="reset">Сбросить</button>--}}
	{{--						<button class="b-btn b-btn_lg b-btn_dust b-btn_lg-pad" type="submit">Смотреть варианты</button>--}}
	{{--					</div>--}}
					<input type="hidden" name="special_offer" value="0">
					<input type="hidden" name="sort_field" value="">
					<input type="hidden" name="sort_order" value="">
				</form>
				<div class="b-tags">
					<span class="b-title-5 b-tags__title">Сортировать по </span>
					<div class="b-tags__list">
						<a class="b-tag b-tags__tag sorts-selector js-apartments-sort" data-field="price" data-sort="asc">Цене</a>
						<a class="b-tag b-tags__tag sorts-selector js-apartments-sort" data-field="square" data-sort="asc">Площади</a>
						{{--<a class="b-tag b-tags__tag js-special-sort-filter">Спец. предложению</a>--}}
					</div>
				</div>

				<div class="b-housing-list flex-wrap" id="apartments-list">
                    @include('index2024.partials.filter_card', ['apartments' => $apartments])
				</div>
				<div id="loading" style="display: none; text-align: center; padding: 40px 0;" data-infinite-scroll-loader>
					<div class="preloader" style="width: 50px; height: 50px; margin: 0 auto; position: relative;" data-preloader>
							<div style="position: absolute; width: 100%; height: 100%; border: 4px solid #f3f3f3; border-top: 4px solid #4a6244; border-radius: 50%; animation: spin 1s linear infinite;"></div>
					</div>
					<p style="margin-top: 15px; color: #4a6244; font-weight: 500;" data-loader-text>Загружаем ещё варианты...</p>
				</div>

				<style>
					@keyframes spin {
							0% { transform: rotate(0deg); }
							100% { transform: rotate(360deg); }
					}
					.preloader-error {
							border-color: #ff6b6b !important;
					}
				</style>

		@if(empty($wide))
			</div>
		@endif
	</section>
	@prepend('scripts')
		<script>
			var filterDataJson = JSON.parse(@json($filtersData['filterDataJson']));
		</script>
	@endprepend
@endif

@extends('index2024.layouts.layout', ['body_class' => 'p-favorite'])

@php
    $favorites = session()->get('favorites', []);
    $compare = session()->get('compare', []);
@endphp

@section('content')
	<div class="l-container-fix">
		{{ Breadcrumbs::render('compare') }}
		<div class="b-title-big-wrap">
			<span class="b-title-big-2 text-dark-gray"> <span>Сравнить квартиры</span></span>
		</div>
	</div>
	<section class="b-comparison" data-js-sort="true">
		<div class="l-container">
			<div class="b-comparison__items">
				<div class="b-comparison__btns">
					<!--<div class="b-dropdown b-dropdown_sort" data-dropdown="true" data-js-sort-by="true">
						<input type="hidden" value="0" />
						<div class="b-dropdown__input" data-dropdown-input="true"><span class="b-dropdown__input-text" data-dropdown-input-text="true">Сортировать</span></div>
						<div class="b-dropdown__container">
							<a class="b-dropdown__link" data-dropdown-link="true" data-value="0">Сортировать</a><a class="b-dropdown__link" data-dropdown-link="true" data-value="1">Сортировать</a>
						</div>
					</div>-->
					<a class="b-btn-share" data-share-link="{{ url('/compare?token=' . $token) }}"><img class="b-btn-share__icon" src="{{ asset('assets/index2024/img/share.svg') }}" alt="" role="presentation" /><span>Поделиться</span></a>
				</div>
				<label class="b-checkbox-diff" for="diff">
					<input class="b-checkbox-diff__input" type="checkbox" id="diff" /><span class="b-checkbox-diff__label"></span><span class="b-checkbox-diff__wrap"><span class="b-checkbox-diff__text">Только различия</span></span>
				</label>
			</div>
		</div>
		<div class="l-container l-container--table-comparison">
			<div class="b-comparison__grid" data-js-sort-container="true">
				<div class="b-comparison__wrapper">
					<div class="b-comparison__scroll">
						<table class="b-comparison__table">
							<thead>
								<tr class="b-comparison__row b-comparison__row--header">
									<th class="b-comparison__cell b-comparison__cell--header"></th>
									@foreach($apartments as $apartment)
                           	        @php
                                            $isFavorite = in_array($apartment->id, $favorites);
                                            $isCompare = in_array($apartment->id, $compare);
                         			@endphp
    									<th class="b-comparison__cell b-comparison__cell--flat-header" data-flat="{{ $loop->iteration }}">
    										<div class="b-comparison__drag-handle" data-js-draggable="true">
    											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    												<path d="M10 5C10 5.82843 9.32843 6.5 8.5 6.5C7.67157 6.5 7 5.82843 7 5C7 4.17157 7.67157 3.5 8.5 3.5C9.32843 3.5 10 4.17157 10 5Z" fill="#43403D"></path>
    												<path d="M10 12C10 12.8284 9.32843 13.5 8.5 13.5C7.67157 13.5 7 12.8284 7 12C7 11.1716 7.67157 10.5 8.5 10.5C9.32843 10.5 10 11.1716 10 12Z" fill="#43403D"></path>
    												<path d="M10 19C10 19.8284 9.32843 20.5 8.5 20.5C7.67157 20.5 7 19.8284 7 19C7 18.1716 7.67157 17.5 8.5 17.5C9.32843 17.5 10 18.1716 10 19Z" fill="#43403D"></path>
    												<path d="M17 5C17 5.82843 16.3284 6.5 15.5 6.5C14.6716 6.5 14 5.82843 14 5C14 4.17157 14.6716 3.5 15.5 3.5C16.3284 3.5 17 4.17157 17 5Z" fill="#43403D"></path>
    												<path d="M17 12C17 12.8284 16.3284 13.5 15.5 13.5C14.6716 13.5 14 12.8284 14 12C14 11.1716 14.6716 10.5 15.5 10.5C16.3284 10.5 17 11.1716 17 12Z" fill="#43403D"></path>
    												<path d="M17 19C17 19.8284 16.3284 20.5 15.5 20.5C14.6716 20.5 14 19.8284 14 19C14 18.1716 14.6716 17.5 15.5 17.5C16.3284 17.5 17 18.1716 17 19Z" fill="#43403D"></path>
    											</svg>
    										</div>
    										<div class="b-comparison__switch" data-js-switch="true">
    											<button class="b-comparison__switch-btn --disabled"><img class="b-comparison__switch-btn_icon--left" src="../img/chevron-dropdown.svg" alt="" /></button>
    											<span class="b-comparison__switch-value">{{ $loop->iteration }}/{{ $loop->count }}</span>
    											<button class="b-comparison__switch-btn"><img class="b-comparison__switch-btn_icon--right" src="../img/chevron-dropdown.svg" alt="" /></button>
    										</div>
    										<div class="b-comparison__flat-title">{{ $apartment->rooms }}-комнатная, {{ $apartment->square_value }} м²</div>
    										<div class="b-comparison__flat-price">@if($apartment->show_price)
                                            {{ number_format($apartment->price_byn, 0, '.', ' ') }} <i class="currency-icon nbrb-icon">BYN</i>
                                        @else
                                            Не указано
                                        @endif</div>
    										<div class="b-carousel-wrap">
    											<div class="b-carousel-wrap__btn-wrap">
                            <a class="b-mini-btn b-mini-btn_favorite {{ $isFavorite ? 'act' : '' }}" data-js-add-fav="true" data-apartment-id="{{ $apartment->id }}">
    													<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    														<path
    															d="M15.696 4C18.871 4 21 6.98 21 9.755C21 15.388 12.161 20 12 20C11.839 20 3 15.388 3 9.755C3 6.98 5.129 4 8.304 4C10.119 4 11.311 4.905 12 5.711C12.689 4.905 13.881 4 15.696 4Z"
    															stroke="#8E9C74"
    															stroke-width="1.5"
    															stroke-linecap="round"
    															stroke-linejoin="round"
    														></path>
    													</svg>
    												</a>
														<a class="b-mini-btn b-mini-btn_delete" data-js-comp-delete="true" data-apartment-id="{{ $apartment->id }}">
															<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8E9C74" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
																<path d="M3 6h18"></path>
																<path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
																<path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
																<line x1="10" y1="11" x2="10" y2="17"></line>
																<line x1="14" y1="11" x2="14" y2="17"></line>
															</svg>
														</a>
    											</div>
    											<div class="b-carousel-wrap__carousel" data-image-switcher="true">
    												<div class="b-carousel-wrap__slide"><img height="184" class="b-property-card__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation"/></div>
    												<div class="b-carousel-wrap__slide"><img height="184" class="b-property-card__img" src="{{ optional($apartment->compareImage)->getUrl('slide') }}" alt="" role="presentation"/></div>
    												<div class="b-carousel-wrap__slide"><img height="184" class="b-property-card__img" src="{{ optional($apartment->houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/></div>
    											</div>
    										</div>

    									</th>
									@endforeach
								</tr>
							</thead>
							<tbody>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Стоимость</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											@if($apartment->show_price)
                                            {{ number_format($apartment->price_byn, 0, '.', ' ') }} <i class="currency-icon nbrb-icon">BYN</i>
                                        @else
                                            Не указано
                                        @endif
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Общая площадь, м²</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											{{ $apartment->square_value }} м²
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Кол-во комнат</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											{{ $apartment->rooms }}
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Высота потолков, м</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
										@if(optional($apartment->custom_attributes)->stats->isNotEmpty())
                                            @foreach($apartment->custom_attributes->stats as $stat)
                                                @if($stat['title'] === "Высота потолков")
                                                    {{ $stat['value'] }}
                                                @endif
                                            @endforeach
                                        @endif
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Этаж</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											{{ $apartment->floor->floor_number }} из {{ $apartment->houseType->floors->where('entrance_number', $apartment->floor->entrance_number)->last()->floor_number }}
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Подъезд</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											{{ $apartment->floor->entrance_number }}
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Дом</td>
									@foreach($apartments as $apartment)
									<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
										<a class="b-comparison__cell-link" href="{{ $apartment->houseType->href }}"> <img src="{{ optional($apartment->houseType->image)->getUrl('label', $apartment->houseType) }}" /><span>{{ $apartment->houseType->title }}</span></a>
									</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Отделка</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
              						        @foreach($apartment->apartmentDecorations as $apartmentDecoration)
                                                {{ $apartmentDecoration->title }}
                                            @endforeach
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Особенности</td>
									@foreach($apartments as $apartment)
									<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
										<div class="b-comparison__features">
    										@foreach($apartment->apartmentTypes as $apartmentType)
        										<div class="b-comparison__features-item">{{--<img src="https://placehold.co/16x16" />--}}<span>{{ $apartmentType->title }}</span></div>
                                            @endforeach
										</div>
									</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row">
									<td class="b-comparison__cell b-comparison__cell--label">Срок сдачи</td>
									@foreach($apartments as $apartment)
										<td class="b-comparison__cell b-comparison__cell--value" data-flat="{{ $loop->iteration }}">
											{{ $apartment->completion_term_label }}
										</td>
									@endforeach
								</tr>
								<tr class="b-comparison__row b-comparison__row--actions">
									<td class="b-comparison__cell b-comparison__cell--actions"></td>
									@foreach($apartments as $apartment)
									<td class="b-comparison__cell b-comparison__cell--actions" data-flat="{{ $loop->iteration }}">
										<div class="b-comparison__btn-group">
											<a class="b-btn b-btn_lg b-btn_beige im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма Записаться на консультацию"> Забронировать </a>
											<a class="b-btn b-btn_lg b-btn_transparent" href="{{ $apartment->href }}">Подробнее </a>
										</div>
									</td>
									@endforeach
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection

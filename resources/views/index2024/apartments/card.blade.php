@isset($apartment)
    @php
        $favorites = session()->get('favorites', []);
        $isFavorite = in_array($apartment->id, $favorites);

        $compare = session()->get('compare', []);
        $isCompare = in_array($apartment->id, $compare);
    @endphp
    <article class="b-property-card">
		<div class="b-property-card__abs-wrap">
		    <a class="b-mini-btn b-mini-btn_favorite {{ $isFavorite ? 'act' : '' }}" data-js-add-fav="true" data-apartment-id="{{ $apartment->id }}">
				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path
						d="M15.696 4C18.871 4 21 6.98 21 9.755C21 15.388 12.161 20 12 20C11.839 20 3 15.388 3 9.755C3 6.98 5.129 4 8.304 4C10.119 4 11.311 4.905 12 5.711C12.689 4.905 13.881 4 15.696 4Z"
						stroke="#8E9C74"
						stroke-width="1.5"
						stroke-linecap="round"
						stroke-linejoin="round"
					/>
				</svg>
			</a>
			<a class="b-mini-btn b-mini-btn_comparison {{ $isCompare ? 'act' : '' }}" data-js-add-comparison="true" data-apartment-id="{{ $apartment->id }}"><img class="b-mini-btn__icon" src="{{ asset('assets/index2024/img/comparison-green.svg') }}" alt="" role="presentation" /></a>
		</div>
        <div class="b-property-card__labels">
            <div class="b-realt-item b-realt-item_green b-property-card__label">
                <img class="b-realt-item__icon" style="max-width: 24px; max-height: 24px; height:100%" src="{{ optional($apartment->houseType->image)->getUrl('label', $apartment->houseType) }}" alt="" role="presentation"/>
                <span>{{ $apartment->houseType->title }}</span>
            </div>
            <div class="b-label-icon b-property-card__label">
                <span>{{ $apartment->completion_term_label }}</span>
            </div>
        </div>
        <div class="b-property-card__info-wrap">
            <span class="b-text-icon">
                <svg class="icon icon-box ">
                    <use xlink:href="/img/sprite.svg#box"></use>
                </svg>
                <span class="d-max-sm-none">{{ $apartment->formatted_rooms }}</span>
                <span class="d-md-none">{{ $apartment->formatted_rooms }}</span>
            </span>
            <span class="b-text-icon">
                <svg class="icon icon-square ">
                    <use xlink:href="/img/sprite.svg#square"></use>
                </svg>
                <span>{{ $apartment->formatted_area }}</span>
            </span>
            <span class="b-text-icon">
                <svg class="icon icon-layers ">
                    <use xlink:href="/img/sprite.svg#layers"></use>
                </svg>
                <span>{{ $apartment->floor->floor_number }} этаж</span>
            </span>
        </div>
        <a class="b-property-card__carousel-wrap" href="{{ $apartment->href }}">
            <span class="b-property-card__carousel" data-image-switcher="true">
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                <span class="b-property-card__slide">
                    <img height="184" class="b-property-card__img" src="{{ optional($apartment->compareImage)->getUrl('slide') }}" alt="" role="presentation"/>
                </span>
                {{-- @if($apartment->sliderImages && $apartment->sliderImages->isNotEmpty()) --}}
                    <span class="b-property-card__slide">
                        <img height="184" class="b-property-card__img" src="{{ optional($apartment->houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
                    </span>
                {{-- @endif --}}
            </span>
        </a>
        <div class="b-property-card__content">
            @if($apartment->show_price)
                <div class="b-property-card__head">
                    <span class="b-property-card__price"
                          data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}"
                          data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}">
                        {{ number_format($apartment->price_byn, 0, '.', ' ') }}
                    </span>
                    <div class="b-dropdown" data-dropdown="true">
                        <input type="hidden" name="currency" value="byn" data-reset_value="byn"/>
                        <div class="b-dropdown__input" data-dropdown-input="true">
                            <span class="b-dropdown__input-text b-dropdown__input-text_currency" data-dropdown-input-text="true">
                                <svg class="dropdown-icon__currency-byn_lg" width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/>
                                </svg>
                            </span>
                        </div>
                        <div class="b-dropdown__container">
                            <a class="b-dropdown__link"
                               data-dropdown-link="true"
                               data-value="byn"
                               data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}">
                                <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/>
                                </svg>
                            </a>
                            <a class="b-dropdown__link"
                               data-dropdown-link="true"
                               data-value="usd"
                               data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}">$</a>
                            <a class="b-dropdown__link"
                                data-dropdown-link="true"
                                data-value="rub"
                                data-price-rub="{{ number_format($apartment->price_rub, 0, '.', ' ') }}">
                                <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#504D4F"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
            <div class="b-property-card__tags">
                <div class="b-tagging b-tagging_status-{{ $apartment->statusData()->color_class }}">
                    <span>{{ $apartment->statusData()->title }}</span>
                </div>
                @isset($apartment->apartmentTypes)
                    @foreach ($apartment->apartmentTypes as $type)
                        <div class="b-tagging">
                            <span>{{ $type->short_title }}</span>
                        </div>
                    @endforeach
                @endisset
            </div>
            <div class="b-property-card__btns">
                <a class="b-btn b-btn_lg b-btn_transparent" data-id="{{ $apartment->id }}" href="{{ $apartment->href }}">Подробнее</a>
                <a class="b-btn b-btn_lg b-btn_transparent" href="/{{ $apartment->houseType->map_link }}">
                    <span class="d-max-sm-none">На карте</span>
                    <img class="d-md-none" src="{{ asset('img/icon-map.svg') }}"/>
                </a>
                <a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" download="download" data-js-download-btn>
                    <img src="{{ asset('img/download-icon-g.svg') }}"/>
                </a>
            </div>
        </div>
        <a class="b-property-card__link" href="{{ $apartment->href }}"></a>
    </article>
@else
    @php
        $favorites = session()->get('favorites', []);
        $compare = session()->get('compare', []);
    @endphp
    @foreach($apartments as $apartment)
        @php
            $isFavorite = in_array($apartment->id, $favorites);
            $isCompare = in_array($apartment->id, $compare);
        @endphp
        <article class="b-property-card">
            <div class="b-property-card__abs-wrap">
    			<a class="b-mini-btn b-mini-btn_favorite {{ $isFavorite ? 'act' : '' }}" data-js-add-fav="true" data-apartment-id="{{ $apartment->id }}">
    				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    					<path
    						d="M15.696 4C18.871 4 21 6.98 21 9.755C21 15.388 12.161 20 12 20C11.839 20 3 15.388 3 9.755C3 6.98 5.129 4 8.304 4C10.119 4 11.311 4.905 12 5.711C12.689 4.905 13.881 4 15.696 4Z"
    						stroke="#8E9C74"
    						stroke-width="1.5"
    						stroke-linecap="round"
    						stroke-linejoin="round"
    					/>
    				</svg>
    			</a>
    			<a class="b-mini-btn b-mini-btn_comparison {{ $isCompare ? 'act' : '' }}" data-js-add-comparison="true" data-apartment-id="{{ $apartment->id }}" ><img class="b-mini-btn__icon" src="{{ asset('assets/index2024/img/comparison-green.svg') }}" alt="" role="presentation" /></a>
    		</div>
            <div class="b-property-card__labels">
                <div class="b-realt-item b-realt-item_green b-property-card__label">
                    <img class="b-realt-item__icon" style="max-width: 24px; max-height: 24px; height:100%" src="{{ optional($apartment->houseType->image)->getUrl('label', $apartment->houseType) }}" alt="" role="presentation"/>
                    <span>{{ $apartment->houseType->title }}</span>
                </div>
                <div class="b-label-icon b-property-card__label">
                    <span>{{ $apartment->completion_term_label }}</span>
                </div>
            </div>
            <div class="b-property-card__info-wrap">
                <span class="b-text-icon">
                    <svg class="icon icon-box ">
                        <use xlink:href="/img/sprite.svg#box"></use>
                    </svg>
                    <span class="d-max-sm-none">{{ $apartment->formatted_rooms }}</span>
                    <span class="d-md-none">{{ $apartment->formatted_rooms }}</span>
                </span>
                <span class="b-text-icon">
                    <svg class="icon icon-square ">
                        <use xlink:href="/img/sprite.svg#square"></use>
                    </svg>
                    <span>{{ $apartment->formatted_area }}</span>
                </span>
                <span class="b-text-icon">
                    <svg class="icon icon-layers ">
                        <use xlink:href="/img/sprite.svg#layers"></use>
                    </svg>
                    <span>{{ $apartment->floor->floor_number }} этаж</span>
                </span>
            </div>
            <a class="b-property-card__carousel-wrap" href="{{ $apartment->href }}">
                <span class="b-property-card__carousel" data-image-switcher="true">
                    <span class="b-property-card__slide">
                        <img height="184" class="b-property-card__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation"/>
                    </span>
                    <span class="b-property-card__slide">
                        <img height="184" class="b-property-card__img" src="{{ optional($apartment->compareImage)->getUrl('slide') }}" alt="" role="presentation"/>
                    </span>
                    {{-- @if($apartment->sliderImages && $apartment->sliderImages->isNotEmpty()) --}}
                        <span class="b-property-card__slide">
                            <img height="184" class="b-property-card__img" src="{{ optional($apartment->houseType->svgImage)->getUrl('index') }}" alt="" role="presentation"/>
                        </span>
                    {{-- @endif --}}
                </span>
            </a>
            <div class="b-property-card__content">
                @if($apartment->show_price)
                    <div class="b-property-card__head">
                        <span class="b-property-card__price"
                              data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}"
                              data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}"
                              data-price-rub="{{ number_format($apartment->price_rub, 0, '.', ' ') }}">
                            {{ number_format($apartment->price_byn, 0, '.', ' ') }}
                        </span>
                        <div class="b-dropdown" data-dropdown="true">
                            <input type="hidden" name="currency" value="byn" data-reset_value="byn"/>
                            <div class="b-dropdown__input" data-dropdown-input="true">
                                <span class="b-dropdown__input-text b-dropdown__input-text_currency" data-dropdown-input-text="true">
                                    <svg class="dropdown-icon__currency-byn_lg" width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="b-dropdown__container">
                                <a class="b-dropdown__link"
                                   data-dropdown-link="true"
                                   data-value="byn"
                                   data-price-byn="{{ number_format($apartment->price_byn, 0, '.', ' ') }}">
                                    <svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/>
                                    </svg>
                                </a>
                                <a class="b-dropdown__link"
                                   data-dropdown-link="true"
                                   data-value="usd"
                                   data-price-usd="{{ number_format($apartment->price, 0, '.', ' ') }}">$</a>
                                <a class="b-dropdown__link"
                                   data-dropdown-link="true"
                                   data-value="rub"
                                   data-price-rub="{{ number_format($apartment->price_rub, 0, '.', ' ') }}">
                                    <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#504D4F"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="b-property-card__tags">
                    <div class="b-tagging b-tagging_status-{{ $apartment->statusData()->color_class }}">
                        <span>{{ $apartment->statusData()->title }}</span>
                    </div>
                    <div class="b-tagging">
                        <svg class="icon icon-trim ">
                            <use xlink:href="/img/sprite.svg#trim"></use>
                        </svg>
                        <span>Отделка: {{ implode(', ', $apartment->apartmentDecorations->pluck('title')->toArray()) }}</span>
                    </div>
                    @isset($apartment->apartmentTypes)
                        @foreach ($apartment->apartmentTypes as $type)
                            <div class="b-tagging">
                                <span>{{ $type->short_title }}</span>
                            </div>
                        @endforeach
                    @endisset
                </div>
                <div class="b-property-card__btns">
                    <a class="b-btn b-btn_lg b-btn_transparent" data-id="{{ $apartment->id }}" href="{{ $apartment->href }}">Подробнее</a>
                    <a class="b-btn b-btn_lg b-btn_transparent" href="/{{ $apartment->houseType->map_link }}">
                        <span class="d-max-sm-none">На карте</span>
                       <img class="d-md-none" src="{{ asset('img/icon-map.svg') }}" alt="На карте"/>
                    </a>
                    <a class="b-btn b-btn_lg b-btn_transparent" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" download="download" data-js-download-btn>
                        <img src="{{ asset('img/download-icon-g.svg') }}"/>
                    </a>
                </div>
            </div>
            <a class="b-property-card__link" href="{{ $apartment->href }}"></a>
        </article>
    @endforeach
@endisset

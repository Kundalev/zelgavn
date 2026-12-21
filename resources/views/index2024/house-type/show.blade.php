@extends('index2024.layouts.layout', ['body_class' => 'p-housing-type'])

@section('content')
    <style>
        .b-form__col_house-price {
            position: relative;
        }

        .b-form__col_house-price > [data-house-currency-dropdown="true"] {
            position: absolute;
            right: 0;
            top: -10px;
            width: 100px;
        }

        .b-form__col_house-price > .b-range {
            margin-top: 52px;
            width: 100%;
        }

        [data-house-currency-dropdown="true"] .b-dropdown__input {
            justify-content: center;
        }
        .b-form__col_house-price_unavailable {
            opacity: .5;
        }

        .b-range_price-unavailable .noUi-handle {
            position: absolute;
            pointer-events: none;
            cursor: default;
        }

        .b-range_price-unavailable .noUi-handle-lower {
            left: 0;
            right: auto;
        }

        .b-range_price-unavailable .noUi-handle-upper {
            right: 0;
        }

    </style>
    <div class="l-container-fix">
        {{ Breadcrumbs::render('house-type.show', $houseType) }}
        <h1 class="b-title-big-2 text-dark-gray"> {{ $houseType->title }}</h1>

        <div class="b-about-label-row">
            @if(optional($houseType->custom_attributes)->finish_date_str)
                <div class="b-about-label b-about-label_transparent">
                    <div class="b-about-label__title-wrap">
                        <span class="text-l-dust">Окончание строительства </span>
                    </div>
                    <div class="b-about-label__title-wrap">
                        <span>{{ optional($houseType->custom_attributes)->finish_date_str }}</span>
                    </div>
                </div>
            @endif
            @if($houseType->quarterTitle)
                <a class="b-btn b-btn_outline-light-green b-about-label-row__btn" @if(optional($houseType->custom_attributes)['latitude']) href="https://zelgavan.by/map?lat={{ optional($houseType->custom_attributes)['latitude'] }}&lng={{ optional($houseType->custom_attributes)['longitude'] }}&zoom={{ optional($houseType->custom_attributes)['map_zoom'] }}" @endif>
                    <span>Квартал «{{ $houseType->quarterTitle }}»</span>
                    <svg class="icon icon-arrow-next ">
                        <use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
                    </svg>
                </a>
            @endif
            @if(optional($houseType->custom_attributes)->video_btn_title && optional($houseType->custom_attributes)->video_btn_link)
                <a class="b-btn b-btn_outline-light-green b-btn_video b-about-label-row__btn" href="{{ $houseType->custom_attributes->video_btn_link }}" target="_blank" rel="nofollow">
                    <span>{{ $houseType->custom_attributes->video_btn_title }}</span>
                </a>
            @endif
        </div>
    </div>
    <section class="b-s-presintation @if($realtyType->id != 2) mb-none @endif">
        <div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
            <svg class="icon icon-scroll ">
                <use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
            </svg>
        </div>
        <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_mob-overflow">
            <img class="b-s-presintation__img" src="{{ optional($houseType->svgImage)->getUrl('index') }}" />
            @if(!$houseType->floors->isEmpty())
                <svg class="b-s-presintation__svg-house" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
                    @foreach($houseType->floors as $floor)
                        @php
                            $floorTooltipApartments = $floor->getApartmentsTooltipStr();
                            $floorTooltipPrice = $floorTooltipApartments ? $floor->apartmentsMinPriceM : null;
                        @endphp
                        <a class='b-s-presintation__point' href='{{ $floor->href }}' data-point-apartments='true' data-entrance='{{ $floor->entrance_number }}' data-storey='{{ $floor->floor_number }}' data-price='{{ $floorTooltipApartments ? ($floorTooltipPrice > 0 ? $floorTooltipPrice . "$" : "") : "Распродано" }}' data-apartments='{{ $floorTooltipApartments }}'>
                            {!! $floor->svg_content !!}
                        </a>
                    @endforeach
                </svg>
            @endif
            <a class="b-s-presintation__mob-loupe im-popup-link" data-id="house_item">
                <span class="b-btn b-btn_round-lg b-btn_transparent-beige"><img src="/assets/index2024/img/loupe.svg"></span>
            </a>
        </div>
    </section>

    <div class="im-popups">
        <div class="im-popup im-popup_full" id="house_item" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup b-popup_no-pads"><a class="b-popup__close">&#10008;</a>
                    <section class="b-s-presintation mb-none" data-presintation-popup="true" data-apart-static-tooltip="true">
                        <div class="b-s-presintation__apartments-wrap">
                            <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
                                <img class="b-s-presintation__img b-s-presintation__img_max-height-none" src="{{ optional($houseType->svgImage)->getUrl('index') }}" />
                                @if(!$houseType->floors->isEmpty())
                                    <svg class="b-s-presintation__svg-house" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        @foreach($houseType->floors as $floor)
                                            @php
                                                $floorTooltipApartments = $floor->getApartmentsTooltipStr();
                                                $floorTooltipPrice = $floorTooltipApartments ? $floor->apartmentsMinPriceM : null;
                                            @endphp
                                            <a class='b-s-presintation__point' href='{{ $floor->href }}' data-point-apartments='true' data-entrance='{{ $floor->entrance_number }}' data-storey='{{ $floor->floor_number }}' data-price='{{ $floorTooltipApartments ? ($floorTooltipPrice > 0 ? $floorTooltipPrice . "$" : "") : "Распродано" }}' data-apartments='{{ $floorTooltipApartments }}'>
                                                {!! $floor->svg_content !!}
                                            </a>
                                        @endforeach
                                    </svg>
                                @endif
                            </div>
                            <div class="b-animated-arrows b-s-presintation__arrows">
								<span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-l-dust.svg">
								</span>
                                <span class="b-animated-arrows__sep"></span>
                                <span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-r-dust.svg">
								</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($searchData))
        <section class="b-s-filter content_filter" data-js-api="realty-search">
            <div class="l-container-fix">
                <span class="b-title-3 b-s-filter__title text-dust">Подобрать свободную квартиру <br><span class="text-dark-gray">в {{ $houseType->title }} </span></span>
                <form class="b-form" action="{{ route('index.realty.search.index') }}" method="GET">
                    <div class="b-form__grid b-s-filter__grid">

                        <div class="b-form__col">
                            @if($searchData['floors'])
                                <label class="b-label">Этаж дома</label>
                                <div class="b-row-checkboxes">
                                    @foreach($searchData['floors'] as $floor)
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="floor_{{ $floor }}" name="floors[]" value="{{ $floor }}">
                                            <label class="b-checkbox-custom__label" for="floor_{{ $floor }}">{{ $floor }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="b-form__col">
                            @if($searchData['rooms'] || $searchData['hasStudio'])
                                <label class="b-label">Количество комнат</label>
                                <div class="b-row-checkboxes">
                                    @if($searchData['hasStudio'])
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="room_0" name="studio" value="1"/>
                                            <label class="b-checkbox-custom__label" for="room_0">Студия
                                            </label>
                                        </div>
                                    @endif
                                    @if($searchData['rooms'])
                                        @foreach($searchData['rooms'] as $room)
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
                            <label class="b-label">Площадь, м.кв.</label>
                            <div class="b-range" data-min="{{ $searchData['minSquare'] }}" data-max="{{ $searchData['maxSquare'] }}" data-min-start="{{ $searchData['minSquare'] }}" data-max-start="{{ $searchData['maxSquare'] }}" data-range="true">
                                <div data-range-slide="true"></div>
                                <div class="b-range__content">
                                    <div class="b-range__label">
                                        <input class="b-input" data-range="input_1" data-default="0" readonly="readonly" type="text" name="min_square"/>
                                        <span class="b-range__text" data-range="text_1">{{ $searchData['minSquare'] }}</span>
                                    </div>
                                    <div class="b-range__label">
                                        <input class="b-input" data-range="input_2"  data-default="1000" readonly="readonly" type="text" name="max_square"/>
                                        <span class="b-range__text" data-range="text_2">{{ $searchData['maxSquare'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($searchData['hasVisiblePrices'])
                        <div class="b-form__col b-form__col_house-price">
                            @php
                                $houseFilterCurrency = request()->input('currency', 'byn');
                                if (!in_array($houseFilterCurrency, ['byn', 'usd', 'rub'], true)) {
                                    $houseFilterCurrency = 'byn';
                                }
                                $houseFilterPrices = $searchData['prices'][$houseFilterCurrency];
                            @endphp
                            <label class="b-label">Стоимость</label>
                                <div class="b-range"
                                    data-range="true"
                                    data-price-range="true"
                                    data-min="{{ $houseFilterPrices['min'] }}"
                                    data-max="{{ $houseFilterPrices['max'] }}"
                                    data-min-start="{{ $houseFilterPrices['min'] }}"
                                    data-max-start="{{ $houseFilterPrices['max'] }}">
                                    <div data-range-slide="true"></div>
                                    <div class="b-range__content">
                                        <div class="b-range__label">
                                            <input class="b-input" data-range="input_1" data-default="{{ $houseFilterPrices['min'] }}" readonly="readonly" type="text" name="price_m_min"/>
                                            <span class="b-range__text" data-range="text_1">{{ $houseFilterPrices['min'] }}</span>
                                        </div>
                                        <div class="b-range__label">
                                            <input class="b-input" data-range="input_2" data-default="{{ $houseFilterPrices['max'] }}" readonly="readonly" type="text" name="price_m_max"/>
                                            <span class="b-range__text" data-range="text_2">{{ $houseFilterPrices['max'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="b-dropdown" data-dropdown="true" data-house-currency-dropdown="true">
                                    <input type="hidden" name="currency" value="{{ $houseFilterCurrency }}" data-reset_value="byn">
                                    <div class="b-dropdown__input" data-dropdown-input="true">
                                        <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                            @if($houseFilterCurrency === 'byn')
                                                <svg data-house-currency-icon="byn" class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="BYN">
                                                    <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                                </svg>
                                            @elseif($houseFilterCurrency === 'usd')
                                                $
                                            @else
                                                <svg data-house-currency-icon="rub" class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="RUB">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D" />
                                                </svg>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="b-dropdown__container">
                                        <a class="b-dropdown__link" data-dropdown-link="true" data-value="byn"
                                            data-min="{{ $searchData['prices']['byn']['min'] }}"
                                            data-max="{{ $searchData['prices']['byn']['max'] }}">
                                            <svg data-house-currency-icon="byn" class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="BYN">
                                                <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                            </svg>
                                        </a>
                                        <a class="b-dropdown__link" data-dropdown-link="true" data-value="usd"
                                            data-min="{{ $searchData['prices']['usd']['min'] }}"
                                            data-max="{{ $searchData['prices']['usd']['max'] }}">$</a>
                                        <a class="b-dropdown__link" data-dropdown-link="true" data-value="rub"
                                            data-min="{{ $searchData['prices']['rub']['min'] }}"
                                            data-max="{{ $searchData['prices']['rub']['max'] }}">
                                            <svg data-house-currency-icon="rub" class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="RUB">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D" />
                                            </svg>
                                        </a>
                                    </div>
                            </div>
                        </div>

                        @else
                        <div class="b-form__col b-form__col_house-price b-form__col_house-price_unavailable" data-house-price-unavailable="true" aria-disabled="true">
                            <label class="b-label">Стоимость</label>
                            <div class="b-range b-range_price-unavailable">
                                <div class="noUi-target noUi-ltr noUi-horizontal" aria-hidden="true">
                                    <span class="noUi-handle noUi-handle-lower"><span class="noUi-touch-area"></span></span>
                                    <span class="noUi-handle noUi-handle-upper"><span class="noUi-touch-area"></span></span>
                                </div>
                                <div class="b-range__content">
                                    <div class="b-range__label"><span class="b-range__text">0</span></div>
                                    <div class="b-range__label"><span class="b-range__text">Не указано</span></div>
                                </div>
                            </div>
                            <div class="b-dropdown" data-house-currency-dropdown="true" aria-disabled="true">
                                <div class="b-dropdown__input"><span class="b-dropdown__input-text">BYN</span></div>
                            </div>
                        </div>
                        @endif

                            <div class="b-form__col">
                                <label class="b-label">Отделка</label>
                                <div class="b-dropdown dropdown_content" data-dropdown="true">
                                    <input type="hidden" name="decorations[]" value="{{ in_array('any', request()->input('decorations', [])) ? 'any' : (request()->input('decorations.0') ?? 'any') }}" data-reset_value="any">
                                    <div class="b-dropdown__input" data-dropdown-input="true">
                                        <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                            @php
                                                $selectedDecorations = request()->input('decorations', []);
                                                if(empty($selectedDecorations) || in_array('any', $selectedDecorations)) {
                                                    echo 'Все варианты';
                                                } else {
                                                    $firstSelected = $selectedDecorations[0] ?? 'any';
                                                    $selectedDecoration = $decorations->firstWhere('id', $firstSelected);
                                                    echo $selectedDecoration ? $selectedDecoration->title : 'Все варианты';
                                                }
                                            @endphp
                                        </span>
                                    </div>
                                    <div class="b-dropdown__container">
                                        <a class="b-dropdown__link {{ empty(request()->input('decorations')) || in_array('any', request()->input('decorations', [])) ? 'is-active' : '' }}"
                                        data-dropdown-link="true"
                                        data-value="any">
                                            Все варианты
                                        </a>

                                        @foreach($decorations as $decoration)
                                            <a class="b-dropdown__link {{ in_array($decoration->id, request()->input('decorations', [])) ? 'is-active' : '' }}"
                                            data-dropdown-link="true"
                                            data-value="{{ $decoration->id }}">
                                                {{ $decoration->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>


                            <div class="b-form__col">
                                <label class="b-label">Дополнительно</label>
                                <div class="b-dropdown dropdown_content" data-dropdown="true">
                                    <input type="hidden" name="types[]" value="{{ in_array('any', request()->input('apartment_types', [])) ? 'any' : (request()->input('apartment_types.0') ?? 'any') }}" data-reset_value="any">
                                    <div class="b-dropdown__input" data-dropdown-input="true">
                                        <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                            @php
                                                $selectedValues = request()->input('apartment_types', []);
                                                if(empty($selectedValues) || in_array('any', $selectedValues)) {
                                                    echo 'Все варианты';
                                                } else {
                                                    $firstSelected = $selectedValues[0] ?? 'any';
                                                    $selectedType = $filters['apartmentTypes']->firstWhere('id', $firstSelected);
                                                    echo $selectedType ? $selectedType->title : 'Все варианты';
                                                }
                                            @endphp
                                        </span>
                                    </div>
                                    <div class="b-dropdown__container">
                                        <a class="b-dropdown__link {{ empty(request()->input('apartment_types')) || in_array('any', request()->input('apartment_types', [])) ? 'is-active' : '' }}"
                                        data-dropdown-link="true"
                                        data-value="any">
                                            Все варианты
                                        </a>

                                        @foreach($apartmentTypes as $apartmentType)
                                            <a class="b-dropdown__link {{ in_array($apartmentType->id, request()->input('apartment_types', [])) ? 'is-active' : '' }}"
                                            data-dropdown-link="true"
                                            data-value="{{ $apartmentType->id }}">
                                                {{ $apartmentType->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="warn" data-js-wran>
                        <div class="warn-left">
                            <img class="warn-img" src="/img/warn-p.svg">
                            <span class="warn-text">Нет доступных квартир по выбранным параметрам</span>
                        </div>
                        <span class="warn-line"></span>
                    </div>
                    <div class="b-btns-row b-s-filter__btns">
                        <button class="b-btn b-btn_lg b-btn_transparent b-s-filter__btn" type="reset" data-reset-form="true">Сбросить</button>

                        <button class="b-btn b-btn_lg b-btn_dust b-s-filter__btn b-s-filter__btn-mw snow-bg snow-top-first" type="submit">
                            <span>Смотреть варианты</span>
                        </button>

                    </div>
                    <input type="hidden" name="hous_type_id" value="{{ $houseType->id }}">
                </form>
            </div>
        </section>
        
    @endif

    @if($realtyType->id != 2)
    {{-- <div class="l-container-fix-c">
        <div class="b-personal-selection">
            <div class="b-personal-selection__left">
                    <svg class="icon icon-user ">
                        <use xlink:href="/img/sprite.svg#user"></use>
                    </svg>
                <p>Закажите персональный подбор недвижимости</p>
            </div>
            <a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link snow-bg snow-top-first" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
        </div>
    </div> --}}

    <section class="b-s-callback">
        <div class="l-container-fix">
            <div class="b-s-callback__title-wrap">
                <img class="b-s-callback__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation"/>
                <span class="b-title-3 text-dark-green b-s-callback__title"><span class="text-l-green">Подберем квартиру</span><br> по вашим параметрам</span>
            </div>
            <form class="b-form b-s-callback__form _form" action="{{ route('index.form', 'callback') }}"  data-success_popup="success_request">
                <p class="b-form__top-caption">Заполните форму и мы поможем найти идеальный вариант для вас.</p>
                <div class="b-form__grid">
                    <div class="b-form__grid-col">
                        <input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
                    </div>
                    <div class="b-form__grid-col">
                        <div class="b-tel" data-js-tel="true">
							<div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
								<div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
								</div>
							</div><input class="b-input b-input_tel" type="text" placeholder="Телефон" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone" required>
						</div>
                    </div>
                </div>
                <div class="b-form__btm">
                    <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" type="submit">Отправить заявку</button>
                    <p class="b-form__caption">Нажимая на кнопку, вы принимаете<br>
                        <a href="/pages/usloviya-obrabotki">условия обработки персональных данных</a>
                    </p>
                </div>
                <input type="hidden" name="form_name" value="Форма персональный подбор">
            </form>
        </div>
    </section>


    @endif
    
@php
    $customAttributes = optional($houseType->custom_attributes);
    $hasTabs = !empty($customAttributes->tabs) && !empty($customAttributes->tabs[1]);
@endphp

@if(!$hasTabs)

    @if($customAttributes->content_title || $customAttributes->content)
        <section class="b-s-house-info">
            @if($customAttributes->content_first)
                <div class="b-s-house-info__top l-container-fix">
                    <div class="b-s-house-info__text">
                        {{ $customAttributes->content_first }}
                    </div>
                </div>
            @endif
            <div class="l-container-fix-r">
                @if($customAttributes->content_label)
                    <div class="b-label-title-wrap">
                        <span class="b-label-title b-label-title_beige">
                        <img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation">
                            <span>{{ $customAttributes->content_label }}</span>
                        </span>
                    </div>
                @endif
                @if($customAttributes->content_title)
                    <span class="b-title-2 b-title-2_content text-dust-beige">{!! $customAttributes->content_title !!}</span>
                @endif
                @if($customAttributes->content_without_columns)
                    <div class="b-s-territory__text classic-text">
                        {!! $customAttributes->content !!}
                    </div>
                @else
                    <div class="b-s-house-info__text-column">
                        {!! $customAttributes->content !!}
                    </div>
                @endif
                @if(!empty($customAttributes->stats) && $customAttributes->stats->isNotEmpty())
                    <div class="b-s-house-info__table">
                        <table>
                            <tr>
                                @foreach($customAttributes->stats as $stat)
                                    <td>
                                        <span class="b-title-big-1 text-dust mb-8">
                                            {{ $stat['value'] ?? '' }} <span class="text-md text-uppercase">{{ $stat['postfix'] ?? '' }}</span>
                                        </span>
                                        @if(!empty($stat['title']))
                                            <span class="b-title-4 text-dust-beige">{{ $stat['title'] }}</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </div>
                @endif
                @if($customAttributes->content_last)
                    <div class="b-s-house-info__text">
                        {{ $customAttributes->content_last }}
                    </div>
                @endif
            </div>
        </section>
    @endif

@else


        <section class="b-s-house-info">
            @if($customAttributes->content_first)
                <div class="b-s-house-info__top l-container-fix content_container">
                    <div class="b-s-house-info__text">
                        {{ $customAttributes->content_first }}
                    </div>
                </div>
            @endif
            <div class="l-container-fix-r">
                @if($customAttributes->content_label)
                    <div class="b-label-title-wrap">
                        <span class="b-label-title b-label-title_beige">
                        <img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation">
                            <span>{{ $customAttributes->content_label }}</span>
                        </span>
                    </div>
                @endif
                @if($customAttributes->content_title)
                    <span class="b-title-2 b-title-2_content text-dust-beige content_title">{!! $customAttributes->content_title !!}</span>
                @endif
                @if($customAttributes->content_without_columns)
                    <div class="b-s-territory__text classic-text">
                        {!! $customAttributes->content !!}
                    </div>
                @else
                    <div class="b-side-categories-grid content_tabs" data-tabs="true">
                        <div class="b-side-categories-grid__side">
                            <div class="b-category-links-cl">
                                @foreach($customAttributes->tabs as $tab)
                                    @if (!empty($tab['title']) && !empty($tab['content']))
                                    <div class="b-category-links-cl__wrap-gr">
                                        <a class="b-link-icon @if($loop->first) js-act @endif" data-tab-link="{{$loop->index}}">
                                            <svg class="b-link-icon__icon-ws" width="13" height="24" viewBox="0 0 13 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6.5 12.8241C6.48699 12.8828 6.48072 12.9507 6.47469 13.0079L6.46993 13.0486C6.36519 13.8266 6.18206 14.5849 5.87483 15.3105C5.58728 15.9871 5.20484 16.608 4.68496 17.1343C4.17525 17.6507 3.57032 18.0331 2.91016 18.3274C2.25635 18.6183 1.57017 18.8046 0.863993 18.9124C0.720536 18.9341 0.577397 18.9489 0.43394 18.9627L0.37205 18.9686C0.277787 18.9777 0.183524 18.9867 0.0892618 18.9974C0.0591104 19.0003 0.037211 18.9963 0.0226114 18.9852C0.00388581 18.9712 -0.00277923 18.9459 0.00102936 18.9091C0.00638361 18.8618 0.0108002 18.8144 0.0152097 18.7671L0.0153116 18.766L0.0238809 18.6749C0.0359415 18.5437 0.048002 18.4127 0.0664102 18.2816C0.161308 17.5789 0.340946 16.899 0.612309 16.242C0.883671 15.5851 1.24327 14.9804 1.73013 14.4574C2.16495 13.9933 2.67498 13.6304 3.23706 13.3428C4.11621 12.895 5.05122 12.6466 6.02845 12.5322C6.05796 12.5291 6.08748 12.5253 6.11731 12.5214L6.1573 12.5162L6.21792 12.5093C6.16936 12.4943 6.11954 12.4858 6.06971 12.4793C6.03289 12.4746 5.99607 12.471 5.95989 12.4669C5.28006 12.3818 4.61641 12.2316 3.97561 11.9896C3.22723 11.7053 2.53755 11.3195 1.9523 10.7672C1.49146 10.3325 1.12234 9.82256 0.841142 9.25388C0.749418 9.0676 0.661186 8.88124 0.582792 8.69171C0.367289 8.16548 0.21685 7.61957 0.121952 7.06066C0.0813272 6.81535 0.0546671 6.56616 0.0280069 6.31609L0.00420319 6.09641C-0.00563568 6.00486 0.0076944 5.9951 0.0991006 6.00161C0.31143 6.0212 0.524076 6.03755 0.736405 6.06706C1.63523 6.19447 2.50169 6.44295 3.31228 6.86454C3.78296 7.10969 4.22095 7.41362 4.6034 7.783C5.07408 8.23736 5.43684 8.77335 5.72122 9.35844C6.04495 10.0219 6.26045 10.7214 6.38487 11.447C6.42168 11.6601 6.44993 11.8731 6.47818 12.0862L6.49913 12.2413L6.52198 12.0878C6.55022 11.8748 6.57847 11.6618 6.61529 11.4487C6.7397 10.7231 6.9552 10.0236 7.27893 9.36011C7.56331 8.77501 7.92608 8.23902 8.39676 7.78467C8.7792 7.41529 9.21719 7.11135 9.68787 6.86621C10.4985 6.44462 11.3649 6.19614 12.2637 6.06873C12.4761 6.03921 12.6887 6.02287 12.9011 6.00328C12.9452 6.0001 12.9709 6.00074 12.9848 6.01248C12.9998 6.02517 13.001 6.05064 12.996 6.09808L12.9721 6.31776C12.9455 6.56783 12.9188 6.81702 12.8782 7.06232C12.7833 7.62124 12.6329 8.16715 12.4174 8.69338C12.339 8.88291 12.2507 9.06927 12.159 9.25555C11.8778 9.82422 11.5087 10.3342 11.0479 10.7689C10.4626 11.3212 9.77293 11.7069 9.02454 11.9913C8.38374 12.2332 7.7201 12.3835 7.04026 12.4685C6.9552 12.4783 6.86697 12.4848 6.78223 12.511C6.81524 12.5143 6.84729 12.5184 6.87903 12.5226L6.88284 12.5231C6.91267 12.5269 6.94219 12.5307 6.97171 12.5338C7.94893 12.6482 8.88394 12.8966 9.76309 13.3445C10.3252 13.6321 10.8352 13.995 11.27 14.4591C11.7569 14.982 12.1165 15.5867 12.3878 16.2436C12.6592 16.9007 12.8388 17.5805 12.9337 18.2833C12.9442 18.3584 12.9528 18.4335 12.9604 18.5085C12.9661 18.5645 12.9712 18.6205 12.9763 18.6765C12.9836 18.7546 12.9906 18.8327 12.9991 18.9108C13.0023 18.9421 12.9979 18.9651 12.9848 18.9799C12.9709 18.9961 12.9468 19.0025 12.9109 18.9991C12.8166 18.9884 12.7224 18.9794 12.6281 18.9703L12.5662 18.9644C12.4228 18.9506 12.2796 18.9358 12.1362 18.9141C11.43 18.8062 10.7438 18.62 10.09 18.329C9.42984 18.0348 8.82491 17.6524 8.31519 17.136C7.79532 16.6097 7.41287 15.9887 7.12532 15.3122C6.81809 14.5866 6.63496 13.8283 6.53023 13.0503L6.52547 13.0096C6.51944 12.9524 6.51301 12.8845 6.5 12.8241Z" fill="white" />
                                            </svg>
                                            <span>{{ $tab['title'] }}</span>
                                        </a>
                                    </div>
                                    @endif                    
                                @endforeach
                            </div>
                        </div>
                        <div class="b-side-categories-grid__content">
                            @foreach($customAttributes->tabs as $tab)
                                @if (!empty($tab['title']) && !empty($tab['content']))
                                    <div class="b-side-categories-grid__content-inner @if($loop->first) js-act @endif" data-tab-content="{{$loop->index}}">
                                        <p>{!! $tab['content'] !!}</p>
                                    </div>
                                @endif
                            @endforeach                        
                        </div>
                    </div>
                @endif
                @if(!empty($customAttributes->stats) && $customAttributes->stats->isNotEmpty())
                    <div class="b-s-house-info__table">
                        <table>
                            <tr>
                                @foreach($customAttributes->stats as $stat)
                                    <td>
                                        <span class="b-title-big-1 text-dust mb-8">
                                            {{ $stat['value'] ?? '' }} <span class="text-md text-uppercase">{{ $stat['postfix'] ?? '' }}</span>
                                        </span>
                                        @if(!empty($stat['title']))
                                            <span class="b-title-4 text-dust-beige">{{ $stat['title'] }}</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        </table>
                    </div>
                @endif
                @if($customAttributes->content_last)
                    <div class="b-s-house-info__text">
                        {{ $customAttributes->content_last }}
                    </div>
                @endif
            </div>
        </section>

@endif

    @if($houseType->sliderTopImages->isNotEmpty())
        <section class="b-s-presintation cut-line-top-left mb-96">
            <div class="b-s-presintation__slider-wrap">
                <div class="b-quantity b-s-presintation__quantity" data-quantity-presintation="true">
                    <span class="b-quantity__current" data-current="true"> </span>
                    <span class="b-quantity__total" data-total="true"> </span>
                </div>
                <div class="b-nav-slider" data-presintation-nav="true">
                    <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
                        <img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" />
                    </button>
                    <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
                        <img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" />
                    </button>
                </div>
                <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000">
                    @foreach($houseType->sliderTopImages as $index => $image)
                        <div>
                            <div class="b-s-presintation__img-wrap">
                                <img class="b-s-presintation__img b-s-presintation__img_center" src="{{ $image->getUrl('index')}}" />
                                <a class="b-s-presintation__mob-loupe im-popup-link" data-id="house_gallery_second" data-to-slide="{{ $index }}">
									<span class="b-btn b-btn_round-lg b-btn_transparent-beige">
										<img src="/assets/index2024/img/loupe.svg">
									</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <div class="im-popups">
            <div class="im-popup im-popup_full" id="house_gallery_second" data-close-popup="true" data-static="true">
                <div class="im-popup-inside">
                    <div class="b-popup b-popup_no-pads b-popup_transparent">
                        <a class="b-popup__close">&#10008;</a>
                        <section class="b-s-presintation mb-none">
                            <div class="b-s-presintation__slider-wrap">
                                <div class="b-quantity b-s-presintation__quantity b-s-presintation__quantity_popup" data-quantity-presintation="true"><span class="b-quantity__current" data-current="true"></span><span class="b-quantity__total" data-total="true"></span>
                                </div>
                                <div class="b-nav-slider" data-presintation-nav="true">
                                    <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
                                        <img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
                                    </button>
                                    <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
                                        <img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
                                    </button>
                                </div>
                                <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="15000" data-touch-drag-no="true">
                                    @foreach($houseType->sliderTopImages as $image)
                                        <div>
                                            <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
                                                <img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="{{ $image->getUrl('index')}}" />
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="b-animated-arrows b-s-presintation__arrows b-s-presintation__arrows_popup">
								<span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-l-dust.svg">
								</span>
                                    <span class="b-animated-arrows__sep"></span>
                                    <span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-r-dust.svg">
								</span>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if($apartmentTypes->isNotEmpty())
        <section class="b-variants overflow-h">
            <div class="l-container-fix">
                <div class="b-label-title-wrap">
					<span class="b-label-title b-label-title_dust">
						<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation">
						<span>Разнообразие вариантов</span>
					</span>
                </div>
                <span class="b-title-2 b-title-2_content text-dust">Уникальные <br class="visible-desktop"><span class="text-dark-gray">форматы квартир</span></span>
                <div class="b-offer-carousel">
                    <div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
                        @foreach($apartmentTypes as $apartmentType)
                            @if($apartmentType->is_show_block)
                                <div>
                                    @include('index2024.apartment-types.card')
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    @include('index2024.partials.territory', ['entity' => $houseType])
    {{--<section class="b-s-comfortable-territory_content">
        <div class="b-s-comfortable-territory__top-content">
			<div class="l-container-fix">
				<span class="b-label-title b-label-title_light-green">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/>
					<span>Забота о комфорте</span>
				</span>
				
				<span class="b-title-2 b-title-2_content-md">
					
						Благоустроенная <span class="text-l-beige">территория</span>

				</span>
				<div class="b-s-comfortable-territory__text">
                    <p>Территория двора находится между домами 6.4, 6.5, 6.6 будет закрыта для проезда автомобилей и разместит площадку для детей от 1 до 7 лет с зоной отдыха для взрослых под навесом, соседский центр, лавочки для тихого отдыха, зону барбекю, крытый велобокс для хранения велосипедов.</p>
                    <p>При строительстве домов 6.4, 6.5, 6.6 будет актуальна концепция сохранения существующих лесных деревьев, а также предусматривается дополнительная посадка деревьев, кустарников и многолетних трав.</p>
                    <p>Территория, расположенная перед встроенными коммерческими помещениями, будет размещать зоны отдыха, оборудованные уличной мебелью: стульями, столиками, скамейками и велопарковками. Территория отдыха будет отделена зоной озеленения, перекрывающей вид от транзитные пути.</p>
                        
				</div>
				<div class="b-s-comfortable-territory__btn-row">
					<a class="b-btn b-btn_brand b-btn_lg im-popup-link snow-bg snow-top-first" data-href="/popups/callback" data-form_name="Экскурсия со страницы дома">Записаться на экскурсию</a>

					<span class="b-s-comfortable-territory__caption">«Зеленая гавань» — <br> это закрытый жилой комплекс.</span>

				</div>
			</div>
		</div>
        <div class="overflow-h">
			<div class="b-s-comfortable-territory__gallery-wrap">
				<div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000">
					<a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
						<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
					</a>
                    <a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
						<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_360')}}" alt="" role="presentation"/>
					</a>
                    <a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
						<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
					</a>
                    <a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
						<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
					</a>
                    <a href="{{ $image->getUrl('index') }}" data-fancybox="territory">
						<img class="b-territory-gallery__img" src="{{ $image->getUrl('size480_480')}}" alt="" role="presentation"/>
					</a>
				</div>
			</div>
        </div>                                       

    </section> --}}
    @if($houseType->parking)
        <section class="b-s-parking">
            <div class="b-s-parking__img"></div>
            <div class="l-container-fix">
                <div class="b-s-parking__content">
                    <span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Паркинг</span></span>
                    <span class="b-title-2 b-title-2_content-md text-dust-beige">Парковочные<br><span class="text-dust">места</span></span>
                    <div class="b-s-parking__text">
                        {!! optional($houseType->custom_attributes)->parking_content !!}
                    </div>
                    <a class="b-btn b-btn_lg b-btn_dust snow-bg snow-top-second" href="{{ $houseType->parking->href }}">
                        <span>Выбрать место</span>
                        <img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
                    </a>
                </div>
            </div>
        </section>
    @endif

    @include('index2024.partials.callback')
    @include('index2024.partials.construction_progress')
@endsection

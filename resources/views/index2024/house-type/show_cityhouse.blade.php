@extends('index2024.layouts.layout', ['body_class' => 'p-cityhouse'])

@section('pageTitle', $houseType->title)

@php
    $ca = optional($houseType->custom_attributes);
    $tabs = collect($ca->tabs ?? [])->filter(fn ($tab) => !empty($tab['title']) && !empty($tab['content']))->values();
    $floors = $floors ?? $houseType->floors()->orderBy('floor_number')->get();
    $stats = collect($ca->stats ?? [])->filter();
    $galleryImages = $houseType->sliderTopImages;
    $heroImage = optional($houseType->mainImage)->getUrl('') ?: optional($galleryImages->first())->getUrl('index');
    $gallery = $galleryImages->map(fn ($image) => $image->getUrl('index'))->filter()->values();
    if ($gallery->isEmpty() && $heroImage) {
        $gallery = collect([$heroImage]);
    }
    $parking = $houseType->parking;
    $parkingLevels = $parking ? $parking->parkingLevels : collect();
    $parkingLevelsCount = $parkingLevels->count();
    $parkingTotal = 0;
    foreach ($parkingLevels as $parkingLevel) {
        $parkingTotal += $parkingLevel->carplacesAll()->count();
    }
    $parkingSelling = $parking ? $parking->carplaces_for_sell_ct : 0;
    $filterPrices = is_array($searchData) ? ($searchData['prices']['usd'] ?? ['min' => 0, 'max' => 0]) : ['min' => 0, 'max' => 0];
    $featureImages = $gallery->take(6)->values();
    $hasGenplanMap = !empty($mapPointsDataJson) && $mapPointsDataJson !== '[]';
    $hasEasyFinder = !empty($easyFinder);
@endphp

@section('content')
    <style>
        .p-cityhouse .b-genplan-house-marker {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border-radius: 50%;
            background: #8e9c74;
            color: #fff;
        }

        .p-cityhouse .b-s-choose-housing__point-link,
        .p-cityhouse .b-s-choose-housing__point-link:hover,
        .p-cityhouse .b-s-choose-housing__point-link:focus,
        .p-cityhouse .b-s-choose-housing__point-link:active {
            text-decoration: none !important;
        }

        .p-cityhouse .b-genplan-house-marker_custom {
            position: relative;
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            min-width: 100%;
            max-width: none;
            padding: 0 6px;
            box-sizing: border-box;
            overflow: visible;
            border-radius: 28px;
            box-shadow: inset 0 0 0 3px #fff;
        }

        .p-cityhouse .b-genplan-house-marker__number {
            font-size: 16px;
            font-weight: 600;
            line-height: 1;
            letter-spacing: -0.03em;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .p-cityhouse .b-genplan-house-marker__icon {
            width: 28px;
            height: 28px;
            border-radius: 0;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
    </style>
    <nav class="b-city-nav" data-city-nav aria-label="Навигация по странице">
        <div class="b-city-nav__inner">
            @if(!empty($searchData))
                <a class="b-city-nav__item _active" href="#selection" data-city-nav-link>Подбор квартир</a>
            @endif
            @if($apartmentTypes->isNotEmpty())
                <a class="b-city-nav__item" href="#formats" data-city-nav-link>Форматы квартир</a>
            @endif
            @if($decorations->isNotEmpty())
                <a class="b-city-nav__item" href="#finish" data-city-nav-link>Отделка</a>
            @endif
            <a class="b-city-nav__item" href="#buy" data-city-nav-link>Способы покупки</a>
            @if($tabs->isNotEmpty())
                <div class="b-city-nav__drop-wrap" data-city-nav-drop>
                    <button class="b-city-nav__item b-city-nav__item_drop" type="button" aria-expanded="false" data-city-nav-drop-btn><span>Особенности</span><img class="b-city-nav__chevron" src="/assets/index2024/img/chevron-down-black.svg" alt=""></button>
                    <div class="b-city-nav__drop">
                        @foreach($tabs as $tab)
                            <a class="b-city-nav__drop-link" href="#{{ $loop->first ? 'features' : 'feature-'.$loop->index }}">{{ $tab['title'] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($hasGenplanMap)
                <a class="b-city-nav__item" href="#genplan" data-city-nav-link>Генплан</a>
            @endif
            @if($parking)
                <a class="b-city-nav__item" href="#parking" data-city-nav-link>Паркинг</a>
            @endif
            @if($otherCityhouses->isNotEmpty())
                <a class="b-city-nav__item" href="#others" data-city-nav-link>Другие Ситихаусы</a>
            @endif
        </div>
    </nav>

    <section class="b-city-head">
        <div class="l-container-fix">
            {{ Breadcrumbs::render('realty-type.show', $realtyType, $houseType) }}
            <h1 class="b-city-head__title">{{ $houseType->title }}</h1>
        </div>
    </section>

    @if($heroImage)
        <section class="b-city-hero" id="hero">
            <div class="b-city-hero__media">
                <img class="b-city-hero__img" src="{{ $heroImage }}" alt="{{ $houseType->title }}">
                @if($floors->isNotEmpty())
                    <svg class="b-s-presintation__svg-house" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
                        @foreach($floors as $floor)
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
                <a class="b-city-hero__zoom im-popup-link" data-id="house_item" aria-label="Открыть схему">
                    <span class="b-btn b-btn_round-lg b-btn_transparent-beige"><img src="/assets/index2024/img/loupe.svg" alt=""></span>
                </a>
            </div>
            <div class="l-container-fix">
                <div class="b-city-hero__meta">
                    @if($ca->finish_date_str)
                        <div class="b-city-hero__chip"><span>Окончание строительства</span><i class="b-city-hero__chip-sep"></i><strong>{{ $ca->finish_date_str }}</strong></div>
                    @endif
                    @if($houseType->quarterTitle)
                        <a class="b-city-hero__chip _green"><span>Квартал «{{ $houseType->quarterTitle }}»</span><img src="/assets/index2024/img/arr-r.svg" alt=""></a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if(!empty($searchData))
        <section class="b-city-filter" id="selection">
            <div class="l-container-fix">
                <h2 class="b-city-title b-city-filter__title"><span class="b-city-title__gray">Подбор квартир</span><span class="b-city-title__dark"> в {{ $houseType->title }}</span></h2>
                <form class="b-city-filter__form" action="{{ route('index.realty.search.index') }}" method="GET">
                    <div class="b-city-filter__grid">
                        @if(!empty($searchData['floors']))
                            <div class="b-city-filter__field _floor"><span class="b-city-filter__label">Этаж дома</span>
                                <div class="b-city-filter__chips">
                                    @foreach($searchData['floors'] as $floor)
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="city_floor_{{ $floor }}" name="floors[]" value="{{ $floor }}">
                                            <label class="b-checkbox-custom__label" for="city_floor_{{ $floor }}">{{ $floor }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if(!empty($searchData['rooms']) || !empty($searchData['hasStudio']))
                            <div class="b-city-filter__field _rooms"><span class="b-city-filter__label">Количество комнат</span>
                                <div class="b-city-filter__chips">
                                    @if(!empty($searchData['hasStudio']))
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="city_rooms_studio" name="studio" value="1">
                                            <label class="b-checkbox-custom__label" for="city_rooms_studio">Студия</label>
                                        </div>
                                    @endif
                                    @foreach($searchData['rooms'] ?? [] as $room)
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="city_rooms_{{ $room }}" name="rooms[]" value="{{ $room }}">
                                            <label class="b-checkbox-custom__label" for="city_rooms_{{ $room }}">{{ $room }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="b-city-filter__field _area"><span class="b-city-filter__label">Площадь, м²</span>
                            <div class="b-city-range" data-min="{{ $searchData['minSquare'] }}" data-max="{{ $searchData['maxSquare'] }}" data-min-start="{{ $searchData['minSquare'] }}" data-max-start="{{ $searchData['maxSquare'] }}" data-range="true">
                                <div class="b-city-range__fields">
                                    <div class="b-city-range__field"><span>от</span>
                                        <input class="b-city-range__input" type="text" inputmode="numeric" autocomplete="off" data-range="text_value_1" value="{{ $searchData['minSquare'] }}" aria-label="Минимальное значение">
                                        <input type="hidden" data-range="input_1" name="min_square" value="{{ $searchData['minSquare'] }}" readonly>
                                    </div>
                                    <span class="b-city-range__sep">—</span>
                                    <div class="b-city-range__field"><span>до</span>
                                        <input class="b-city-range__input" type="text" inputmode="numeric" autocomplete="off" data-range="text_value_2" value="{{ $searchData['maxSquare'] }}" aria-label="Максимальное значение">
                                        <input type="hidden" data-range="input_2" name="max_square" value="{{ $searchData['maxSquare'] }}" readonly>
                                    </div>
                                </div>
                                <div class="b-city-range__track" data-range-slide="true"></div>
                            </div>
                        </div>
                        @if(!empty($searchData['hasVisiblePrices']))
                            <div class="b-city-filter__field _price"><span class="b-city-filter__label">Стоимость, $</span>
                                <div class="b-city-filter__range-row">
                                    <div class="b-city-range" data-min="{{ $filterPrices['min'] }}" data-max="{{ $filterPrices['max'] }}" data-min-start="{{ $filterPrices['min'] }}" data-max-start="{{ $filterPrices['max'] }}" data-format="0" data-range="true">
                                        <div class="b-city-range__fields">
                                            <div class="b-city-range__field"><span>от</span>
                                                <input class="b-city-range__input" type="text" inputmode="numeric" autocomplete="off" data-range="text_value_1" value="{{ number_format($filterPrices['min'], 0, '', ' ') }}" aria-label="Минимальное значение">
                                                <input type="hidden" data-range="input_1" name="price_m_min" value="{{ $filterPrices['min'] }}" readonly>
                                            </div>
                                            <span class="b-city-range__sep">—</span>
                                            <div class="b-city-range__field"><span>до</span>
                                                <input class="b-city-range__input" type="text" inputmode="numeric" autocomplete="off" data-range="text_value_2" value="{{ number_format($filterPrices['max'], 0, '', ' ') }}" aria-label="Максимальное значение">
                                                <input type="hidden" data-range="input_2" name="price_m_max" value="{{ $filterPrices['max'] }}" readonly>
                                            </div>
                                        </div>
                                        <div class="b-city-range__track" data-range-slide="true"></div>
                                    </div>
                                    @php
                                        $currencyPrices = $searchData['prices'] ?? [];
                                        $currencyLabels = ['usd' => 'Стоимость, $', 'byn' => 'Стоимость, BYN', 'rub' => 'Стоимость, RUB'];
                                    @endphp
                                    <div class="b-dropdown b-city-currency" data-dropdown="true">
                                        <input type="hidden" name="currency" value="usd">
                                        <div class="b-dropdown__input" data-dropdown-input="true"><span class="b-dropdown__input-text" data-dropdown-input-text="true"><svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.5 3.4C7.1 2.1 5.9 1.2 4.5 1.2C2.8 1.2 1.5 2.2 1.5 3.7C1.5 5.2 2.7 5.9 4.5 6.3C6.3 6.7 7.5 7.4 7.5 8.9C7.5 10.4 6.2 11.4 4.5 11.4C2.9 11.4 1.7 10.5 1.3 9.1" stroke="#86807D" stroke-width="1.4" stroke-linecap="round"></path>
                                            <path d="M4.5 0V1.2M4.5 11.4V13.6" stroke="#86807D" stroke-width="1.4" stroke-linecap="round"></path>
                                        </svg></span></div>
                                        <div class="b-dropdown__container">
                                            @foreach(['usd', 'byn', 'rub'] as $currency)
                                                @php
                                                    $currencyPrice = $currencyPrices[$currency] ?? ['min' => 0, 'max' => 0];
                                                @endphp
                                                <a class="b-dropdown__link" data-dropdown-link="true" data-value="{{ $currency }}" data-label="{{ $currencyLabels[$currency] }}" data-min="{{ $currencyPrice['min'] }}" data-max="{{ $currencyPrice['max'] }}" aria-label="{{ strtoupper($currency) }}">
                                                    @if($currency === 'usd')
                                                        <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M7.5 3.4C7.1 2.1 5.9 1.2 4.5 1.2C2.8 1.2 1.5 2.2 1.5 3.7C1.5 5.2 2.7 5.9 4.5 6.3C6.3 6.7 7.5 7.4 7.5 8.9C7.5 10.4 6.2 11.4 4.5 11.4C2.9 11.4 1.7 10.5 1.3 9.1" stroke="#86807D" stroke-width="1.4" stroke-linecap="round"></path>
                                                            <path d="M4.5 0V1.2M4.5 11.4V13.6" stroke="#86807D" stroke-width="1.4" stroke-linecap="round"></path>
                                                        </svg>
                                                    @elseif($currency === 'byn')
                                                        <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M9.99973 8.4696C9.99973 6.52068 8.25991 4.94086 6.11362 4.94086H3.12279V1.33333H8.62423V0H1.74813V7.79568H-0.00138855V9.1317H1.74813V12H3.12169L6.11389 11.9981C8.25879 11.9981 9.9986 10.4183 9.9986 8.4696H9.99973ZM3.12363 7.7949V6.27234C4.11872 6.27234 5.12962 6.2742 6.11445 6.2742C7.50079 6.2742 8.62535 7.25724 8.62535 8.4696C8.62535 9.68196 7.50129 10.6651 6.11445 10.6658H3.12363V9.13092H6.24837V7.7949H3.12363Z" fill="#86807D"></path>
                                                        </svg>
                                                    @else
                                                        <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.21175 0C6.16723 1.59509e-06 7.0837 0.39716 7.75948 1.10483C8.43521 1.81277 8.81558 2.77358 8.81566 3.77469C8.81558 4.77579 8.43513 5.73586 7.75948 6.44374C7.08371 7.15154 6.16741 7.55022 5.21175 7.55022H2.70803V8.62046H5.80193V10.1115H2.70803V12H1.28644V10.1115H0V8.62046H1.28644V7.55022H0V6.05927H1.28644V1.48929H0V0H5.21175ZM2.70803 6.05927H5.21175C5.49812 6.05927 5.78173 6.00033 6.04633 5.88556C6.31097 5.77072 6.55194 5.60279 6.75438 5.39078C6.9569 5.17859 7.11787 4.92613 7.22746 4.64901C7.33696 4.37195 7.39401 4.07458 7.39406 3.77469C7.39403 3.47487 7.33694 3.17746 7.22746 2.90038C7.11789 2.62329 6.95689 2.37081 6.75438 2.15862C6.5518 1.94644 6.31086 1.77779 6.04633 1.66301C5.78177 1.54827 5.49805 1.48929 5.21175 1.48929H2.70803V6.05927ZM8.60981 3.52772V3.52113C8.60768 3.49255 8.60605 3.46396 8.60351 3.43551C8.60629 3.46613 8.6076 3.49695 8.60981 3.52772Z" fill="#86807D"></path>
                                                        </svg>
                                                    @endif
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($decorations->isNotEmpty())
                            <div class="b-city-filter__field _finish _mobile"><span class="b-city-filter__label">Отделка</span>
                                <label class="b-city-select">
                                    <select name="decorations[]">
                                        <option value="">Все варианты</option>
                                        @foreach($decorations as $decoration)
                                            <option value="{{ $decoration->id }}">{{ $decoration->title }}</option>
                                        @endforeach
                                    </select><img src="/assets/index2024/img/chevron-dropdown.svg" alt="">
                                </label>
                            </div>
                        @endif
                        @if($apartmentTypes->isNotEmpty())
                            <div class="b-city-filter__field _extra _mobile"><span class="b-city-filter__label">Дополнительно</span>
                                <label class="b-city-select">
                                    <select name="types[]">
                                        <option value="">Все варианты</option>
                                        @foreach($apartmentTypes as $apartmentType)
                                            <option value="{{ $apartmentType->id }}">{{ $apartmentType->title }}</option>
                                        @endforeach
                                    </select><img src="/assets/index2024/img/chevron-dropdown.svg" alt="">
                                </label>
                            </div>
                        @endif
                    </div>
                    <div class="b-city-filter__actions">
                        @if($hasEasyFinder)
                        <a class="b-city-filter__easy" type="button" data-easy-finder-open aria-haspopup="dialog" aria-controls="easy-finder-modal">
                            <svg class="icon ef-trigger__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_9878_14)">
                                    <path d="M6 3C6 4.06087 5.57857 5.07828 4.82843 5.82843C4.07828 6.57857 3.06087 7 2 7C3.06087 7 4.07828 7.42143 4.82843 8.17157C5.57857 8.92172 6 9.93913 6 11M6 3C6 4.06087 6.42143 5.07828 7.17157 5.82843C7.92172 6.57857 8.93913 7 10 7C8.93913 7 7.92172 7.42143 7.17157 8.17157C6.42143 8.92172 6 9.93913 6 11M6 3V2M6 11V12M17 15C17 13.6739 16.4732 12.4021 15.5355 11.4645C14.5979 10.5268 13.3261 10 12 10C13.3261 10 14.5979 9.47322 15.5355 8.53553C16.4732 7.59785 17 6.32608 17 5M17 15C17 13.6739 17.5268 12.4021 18.4645 11.4645C19.4021 10.5268 20.6739 10 22 10C20.6739 10 19.4021 9.47322 18.4645 8.53553C17.5268 7.59785 17 6.32608 17 5M17 15V16M17 5V4M10 21V22M10 14V13M10 13.5C10 14.5609 9.57857 15.5783 8.82843 16.3284C8.07828 17.0786 7.06087 17.5 6 17.5C7.06087 17.5 8.07828 17.9214 8.82843 18.6716C9.57857 19.4217 10 20.4391 10 21.5C10 20.4391 10.4214 19.4217 11.1716 18.6716C11.9217 17.9214 12.9391 17.5 14 17.5C12.9391 17.5 11.9217 17.0786 11.1716 16.3284C10.4214 15.5783 10 14.5609 10 13.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                                <defs>
                                    <clipPath id="clip0_9878_14">
                                        <rect width="24" height="24" fill="white"></rect>
                                    </clipPath>
                                </defs>
                            </svg><span>Простой подбор</span>
                        </a>
                        @endif
                        <div class="b-city-filter__actions-right">
                            <button class="b-city-filter__reset" type="reset" data-reset-form="true">Сбросить</button>
                            <button class="b-city-filter__submit" type="submit">Смотреть варианты</button>
                        </div>
                    </div>
                    <input type="hidden" name="hous_type_id" value="{{ $houseType->id }}">
                </form>
            </div>
        </section>
    @endif

    @if($apartmentTypes->isNotEmpty())
        <section class="b-city-formats" id="formats">
            <div class="l-container-fix">
                <div class="b-city-section-head">
                    <span class="b-label-title b-label-title_dust">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99985 10.3116C9.98734 10.3681 9.98132 10.4334 9.97552 10.4884L9.97094 10.5275C9.87023 11.2756 9.69414 12.0047 9.39873 12.7024C9.12224 13.353 8.75451 13.95 8.25462 14.4561C7.76451 14.9526 7.18285 15.3203 6.54808 15.6033C5.91942 15.883 5.25963 16.0621 4.58061 16.1658C4.44267 16.1866 4.30504 16.2009 4.1671 16.2141L4.10759 16.2198C4.01695 16.2286 3.92631 16.2372 3.83568 16.2475C3.80668 16.2503 3.78563 16.2465 3.77159 16.2358C3.75358 16.2223 3.74718 16.198 3.75084 16.1626C3.75599 16.1171 3.76023 16.0716 3.76447 16.0261L3.76457 16.025L3.77281 15.9374C3.78441 15.8113 3.796 15.6853 3.8137 15.5592C3.90495 14.8836 4.07768 14.2298 4.33861 13.5981C4.59953 12.9665 4.9453 12.385 5.41344 11.8821C5.83153 11.4359 6.32195 11.0869 6.86241 10.8104C7.70775 10.3798 8.60679 10.141 9.54644 10.031C9.57482 10.028 9.6032 10.0243 9.63188 10.0206L9.67033 10.0156L9.72862 10.009C9.68193 9.99453 9.63403 9.98635 9.58611 9.9801C9.55071 9.97558 9.51531 9.97212 9.48052 9.96818C8.82683 9.88635 8.18871 9.74193 7.57255 9.50924C6.85296 9.23587 6.1898 8.86491 5.62706 8.33385C5.18395 7.91587 4.82902 7.42554 4.55864 6.87873C4.47044 6.69962 4.3856 6.52043 4.31022 6.33819C4.10301 5.8322 3.95836 5.30728 3.86711 4.76987C3.82805 4.53399 3.80241 4.29439 3.77678 4.05393L3.75389 3.8427C3.74443 3.75467 3.75725 3.74529 3.84514 3.75155C4.0493 3.77039 4.25377 3.78611 4.45793 3.81448C5.32219 3.93699 6.15532 4.17592 6.93474 4.58129C7.38731 4.81701 7.80846 5.10925 8.1762 5.46443C8.62878 5.90131 8.97758 6.41669 9.25103 6.97927C9.56231 7.61722 9.76952 8.28981 9.88915 8.98751C9.92455 9.19241 9.95171 9.39722 9.97887 9.60212L9.99902 9.75126L10.021 9.60366C10.0481 9.39885 10.0753 9.19405 10.1107 8.98914C10.2303 8.29145 10.4375 7.61885 10.7488 6.98088C11.0223 6.41828 11.3711 5.90291 11.8237 5.46603C12.1914 5.11086 12.6125 4.81861 13.0651 4.5829C13.8446 4.17752 14.6776 3.9386 15.5419 3.81609C15.7461 3.7877 15.9505 3.77199 16.1548 3.75315C16.1972 3.7501 16.2219 3.75071 16.2352 3.762C16.2497 3.7742 16.2508 3.79869 16.246 3.84431L16.223 4.05554C16.1975 4.29599 16.1718 4.5356 16.1327 4.77146C16.0415 5.30889 15.8969 5.8338 15.6897 6.33979C15.6143 6.52203 15.5294 6.70123 15.4412 6.88034C15.1708 7.42714 14.8159 7.91751 14.3728 8.33549C13.8101 8.86654 13.1469 9.23741 12.4273 9.51087C11.8111 9.74347 11.173 9.88799 10.5193 9.96972C10.4375 9.97914 10.3527 9.98539 10.2712 10.0106C10.303 10.0138 10.3338 10.0177 10.3643 10.0217L10.368 10.0222C10.3967 10.0259 10.425 10.0295 10.4534 10.0325C11.3931 10.1425 12.2921 10.3814 13.1374 10.812C13.6779 11.0886 14.1683 11.4375 14.5864 11.8838C15.0546 12.3865 15.4003 12.968 15.6612 13.5996C15.9222 14.2315 16.0949 14.8851 16.1861 15.5609C16.1962 15.6331 16.2045 15.7053 16.2118 15.7774C16.2173 15.8313 16.2222 15.8851 16.2271 15.939C16.2341 16.0141 16.2408 16.0891 16.249 16.1642C16.2521 16.1943 16.2478 16.2165 16.2352 16.2307C16.2219 16.2463 16.1987 16.2524 16.1642 16.2491C16.0735 16.2389 15.9829 16.2302 15.8923 16.2215L15.8327 16.2158C15.6949 16.2025 15.5572 16.1883 15.4193 16.1674C14.7402 16.0637 14.0804 15.8846 13.4518 15.6048C12.817 15.3219 12.2353 14.9542 11.7452 14.4577C11.2454 13.9516 10.8776 13.3545 10.6011 12.704C10.3057 12.0064 10.1296 11.2772 10.0289 10.5291L10.0243 10.49C10.0185 10.435 10.0124 10.3697 9.99985 10.3116Z" fill="currentColor"></path></svg><span>Форматы квартир</span>
                    </span>
                    <h2 class="b-city-title"><span class="b-city-title__gray">Уникальные форматы</span><span class="b-city-title__dark"> квартир</span></h2>
                </div>
            </div>
            <div class="l-container b-city-formats__container">
                <div class="b-city-formats__grid" data-city-format-slider>
                    @foreach($apartmentTypes as $apartmentType)
                        @php
                            $formatImage = optional($apartmentType->previewImage)->getUrl('preview');
                        @endphp
                        <article class="b-card-offer b-card-offer_second b-city-format-card">
                            <div class="b-card-offer__bg" style="background-image: url({{ $formatImage }});"></div>
                            <a class="b-card-offer__layout-link" href="{{ $apartmentType->href }}" aria-label="{{ $apartmentType->title }}"></a>
                            <div class="b-card-offer__content">
                                <div class="b-card-offer__bottom">
                                    <h3 class="b-title-2 b-card-offer__title b-city-format-card__title">{{ $apartmentType->title }}</h3>
                                    @if($apartmentType->short_content)
                                        <div class="b-card-offer__text b-city-format-card__text">
                                            <p>{{ $apartmentType->short_content }}</p>
                                        </div>
                                    @endif
                                    <span class="b-btn b-btn_beige b-btn_lg b-card-offer__btn b-city-format-card__btn">Выбрать квартиру</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($decorations->isNotEmpty())
        <section class="b-city-finish" id="finish">
            <div class="l-container-fix">
                <div class="b-city-section-head _finish">
                    <span class="b-label-title b-label-title_beige">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99985 10.3116C9.98734 10.3681 9.98132 10.4334 9.97552 10.4884L9.97094 10.5275C9.87023 11.2756 9.69414 12.0047 9.39873 12.7024C9.12224 13.353 8.75451 13.95 8.25462 14.4561C7.76451 14.9526 7.18285 15.3203 6.54808 15.6033C5.91942 15.883 5.25963 16.0621 4.58061 16.1658C4.44267 16.1866 4.30504 16.2009 4.1671 16.2141L4.10759 16.2198C4.01695 16.2286 3.92631 16.2372 3.83568 16.2475C3.80668 16.2503 3.78563 16.2465 3.77159 16.2358C3.75358 16.2223 3.74718 16.198 3.75084 16.1626C3.75599 16.1171 3.76023 16.0716 3.76447 16.0261L3.76457 16.025L3.77281 15.9374C3.78441 15.8113 3.796 15.6853 3.8137 15.5592C3.90495 14.8836 4.07768 14.2298 4.33861 13.5981C4.59953 12.9665 4.9453 12.385 5.41344 11.8821C5.83153 11.4359 6.32195 11.0869 6.86241 10.8104C7.70775 10.3798 8.60679 10.141 9.54644 10.031C9.57482 10.028 9.6032 10.0243 9.63188 10.0206L9.67033 10.0156L9.72862 10.009C9.68193 9.99453 9.63403 9.98635 9.58611 9.9801C9.55071 9.97558 9.51531 9.97212 9.48052 9.96818C8.82683 9.88635 8.18871 9.74193 7.57255 9.50924C6.85296 9.23587 6.1898 8.86491 5.62706 8.33385C5.18395 7.91587 4.82902 7.42554 4.55864 6.87873C4.47044 6.69962 4.3856 6.52043 4.31022 6.33819C4.10301 5.8322 3.95836 5.30728 3.86711 4.76987C3.82805 4.53399 3.80241 4.29439 3.77678 4.05393L3.75389 3.8427C3.74443 3.75467 3.75725 3.74529 3.84514 3.75155C4.0493 3.77039 4.25377 3.78611 4.45793 3.81448C5.32219 3.93699 6.15532 4.17592 6.93474 4.58129C7.38731 4.81701 7.80846 5.10925 8.1762 5.46443C8.62878 5.90131 8.97758 6.41669 9.25103 6.97927C9.56231 7.61722 9.76952 8.28981 9.88915 8.98751C9.92455 9.19241 9.95171 9.39722 9.97887 9.60212L9.99902 9.75126L10.021 9.60366C10.0481 9.39885 10.0753 9.19405 10.1107 8.98914C10.2303 8.29145 10.4375 7.61885 10.7488 6.98088C11.0223 6.41828 11.3711 5.90291 11.8237 5.46603C12.1914 5.11086 12.6125 4.81861 13.0651 4.5829C13.8446 4.17752 14.6776 3.9386 15.5419 3.81609C15.7461 3.7877 15.9505 3.77199 16.1548 3.75315C16.1972 3.7501 16.2219 3.75071 16.2352 3.762C16.2497 3.7742 16.2508 3.79869 16.246 3.84431L16.223 4.05554C16.1975 4.29599 16.1718 4.5356 16.1327 4.77146C16.0415 5.30889 15.8969 5.8338 15.6897 6.33979C15.6143 6.52203 15.5294 6.70123 15.4412 6.88034C15.1708 7.42714 14.8159 7.91751 14.3728 8.33549C13.8101 8.86654 13.1469 9.23741 12.4273 9.51087C11.8111 9.74347 11.173 9.88799 10.5193 9.96972C10.4375 9.97914 10.3527 9.98539 10.2712 10.0106C10.303 10.0138 10.3338 10.0177 10.3643 10.0217L10.368 10.0222C10.3967 10.0259 10.425 10.0295 10.4534 10.0325C11.3931 10.1425 12.2921 10.3814 13.1374 10.812C13.6779 11.0886 14.1683 11.4375 14.5864 11.8838C15.0546 12.3865 15.4003 12.968 15.6612 13.5996C15.9222 14.2315 16.0949 14.8851 16.1861 15.5609C16.1962 15.6331 16.2045 15.7053 16.2118 15.7774C16.2173 15.8313 16.2222 15.8851 16.2271 15.939C16.2341 16.0141 16.2408 16.0891 16.249 16.1642C16.2521 16.1943 16.2478 16.2165 16.2352 16.2307C16.2219 16.2463 16.1987 16.2524 16.1642 16.2491C16.0735 16.2389 15.9829 16.2302 15.8923 16.2215L15.8327 16.2158C15.6949 16.2025 15.5572 16.1883 15.4193 16.1674C14.7402 16.0637 14.0804 15.8846 13.4518 15.6048C12.817 15.3219 12.2353 14.9542 11.7452 14.4577C11.2454 13.9516 10.8776 13.3545 10.6011 12.704C10.3057 12.0064 10.1296 11.2772 10.0289 10.5291L10.0243 10.49C10.0185 10.435 10.0124 10.3697 9.99985 10.3116Z" fill="currentColor"></path></svg><span>Отделка</span>
                    </span>
                    <h2 class="b-city-title"><span class="b-city-title__dark">Варианты отделки</span></h2>
                    <p class="b-city-finish__desc">Вид отделки, который предусматривает подготовку квартиры к чистовому ремонту и полную отделку санузла.</p>
                    <a class="b-btn b-btn_lg b-btn_brand b-city-finish__btn" href="{{ route('index.finishings.index') }}">Перейти на страницу отделки</a>
                </div>
            </div>
            <div class="l-container-base">
                <div class="b-city-finish__grid">
                    @foreach($decorations as $decoration)
                        <article class="b-card-offer b-card-offer_sm b-city-finish-card">
                            <div class="b-card-offer__bg" style="background-image: url({{ $gallery->get($loop->index % max($gallery->count(), 1)) }});"></div>
                            <a class="b-card-offer__layout-link" href="{{ route('index.finishings.index') }}" aria-label="{{ $decoration->title }}"></a><span class="b-title-2 b-card-offer__title-numb">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="b-card-offer__content b-card-offer__content_padd-md">
                                <div class="b-card-offer__bottom"><span class="b-title-2 b-card-offer__title b-card-offer__title_sm">{{ $decoration->title }}</span>
                                    <div class="b-card-offer__text b-card-offer__text_line-sm">
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($decoration->content), 140) }}</p>
                                    </div>
                                    <span class="b-btn b-btn_beige b-btn_lg b-card-offer__btn">Подробнее</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="b-city-buy" id="buy">
        <div class="l-container">
            <div class="b-city-buy__head">
                <span class="b-label-title b-label-title_dust">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.99985 10.3116C9.98734 10.3681 9.98132 10.4334 9.97552 10.4884L9.97094 10.5275C9.87023 11.2756 9.69414 12.0047 9.39873 12.7024C9.12224 13.353 8.75451 13.95 8.25462 14.4561C7.76451 14.9526 7.18285 15.3203 6.54808 15.6033C5.91942 15.883 5.25963 16.0621 4.58061 16.1658C4.44267 16.1866 4.30504 16.2009 4.1671 16.2141L4.10759 16.2198C4.01695 16.2286 3.92631 16.2372 3.83568 16.2475C3.80668 16.2503 3.78563 16.2465 3.77159 16.2358C3.75358 16.2223 3.74718 16.198 3.75084 16.1626C3.75599 16.1171 3.76023 16.0716 3.76447 16.0261L3.76457 16.025L3.77281 15.9374C3.78441 15.8113 3.796 15.6853 3.8137 15.5592C3.90495 14.8836 4.07768 14.2298 4.33861 13.5981C4.59953 12.9665 4.9453 12.385 5.41344 11.8821C5.83153 11.4359 6.32195 11.0869 6.86241 10.8104C7.70775 10.3798 8.60679 10.141 9.54644 10.031C9.57482 10.028 9.6032 10.0243 9.63188 10.0206L9.67033 10.0156L9.72862 10.009C9.68193 9.99453 9.63403 9.98635 9.58611 9.9801C9.55071 9.97558 9.51531 9.97212 9.48052 9.96818C8.82683 9.88635 8.18871 9.74193 7.57255 9.50924C6.85296 9.23587 6.1898 8.86491 5.62706 8.33385C5.18395 7.91587 4.82902 7.42554 4.55864 6.87873C4.47044 6.69962 4.3856 6.52043 4.31022 6.33819C4.10301 5.8322 3.95836 5.30728 3.86711 4.76987C3.82805 4.53399 3.80241 4.29439 3.77678 4.05393L3.75389 3.8427C3.74443 3.75467 3.75725 3.74529 3.84514 3.75155C4.0493 3.77039 4.25377 3.78611 4.45793 3.81448C5.32219 3.93699 6.15532 4.17592 6.93474 4.58129C7.38731 4.81701 7.80846 5.10925 8.1762 5.46443C8.62878 5.90131 8.97758 6.41669 9.25103 6.97927C9.56231 7.61722 9.76952 8.28981 9.88915 8.98751C9.92455 9.19241 9.95171 9.39722 9.97887 9.60212L9.99902 9.75126L10.021 9.60366C10.0481 9.39885 10.0753 9.19405 10.1107 8.98914C10.2303 8.29145 10.4375 7.61885 10.7488 6.98088C11.0223 6.41828 11.3711 5.90291 11.8237 5.46603C12.1914 5.11086 12.6125 4.81861 13.0651 4.5829C13.8446 4.17752 14.6776 3.9386 15.5419 3.81609C15.7461 3.7877 15.9505 3.77199 16.1548 3.75315C16.1972 3.7501 16.2219 3.75071 16.2352 3.762C16.2497 3.7742 16.2508 3.79869 16.246 3.84431L16.223 4.05554C16.1975 4.29599 16.1718 4.5356 16.1327 4.77146C16.0415 5.30889 15.8969 5.8338 15.6897 6.33979C15.6143 6.52203 15.5294 6.70123 15.4412 6.88034C15.1708 7.42714 14.8159 7.91751 14.3728 8.33549C13.8101 8.86654 13.1469 9.23741 12.4273 9.51087C11.8111 9.74347 11.173 9.88799 10.5193 9.96972C10.4375 9.97914 10.3527 9.98539 10.2712 10.0106C10.303 10.0138 10.3338 10.0177 10.3643 10.0217L10.368 10.0222C10.3967 10.0259 10.425 10.0295 10.4534 10.0325C11.3931 10.1425 12.2921 10.3814 13.1374 10.812C13.6779 11.0886 14.1683 11.4375 14.5864 11.8838C15.0546 12.3865 15.4003 12.968 15.6612 13.5996C15.9222 14.2315 16.0949 14.8851 16.1861 15.5609C16.1962 15.6331 16.2045 15.7053 16.2118 15.7774C16.2173 15.8313 16.2222 15.8851 16.2271 15.939C16.2341 16.0141 16.2408 16.0891 16.249 16.1642C16.2521 16.1943 16.2478 16.2165 16.2352 16.2307C16.2219 16.2463 16.1987 16.2524 16.1642 16.2491C16.0735 16.2389 15.9829 16.2302 15.8923 16.2215L15.8327 16.2158C15.6949 16.2025 15.5572 16.1883 15.4193 16.1674C14.7402 16.0637 14.0804 15.8846 13.4518 15.6048C12.817 15.3219 12.2353 14.9542 11.7452 14.4577C11.2454 13.9516 10.8776 13.3545 10.6011 12.704C10.3057 12.0064 10.1296 11.2772 10.0289 10.5291L10.0243 10.49C10.0185 10.435 10.0124 10.3697 9.99985 10.3116Z" fill="currentColor"></path></svg><span>Способы покупки</span>
                </span>
                <h2 class="b-city-title b-city-title_center"><span class="b-city-title__beige">Выгодные</span><span class="b-city-title__gray"> условия покупки</span></h2>
            </div>
            <div class="b-city-buy__grid">
                <div class="b-city-buy__calc">
                    <div class="b-city-buy__calc-content">
                        <h3 class="b-city-buy__calc-title">Кредитный калькулятор</h3>
                        <p class="b-city-buy__calc-text">Рассчитайте ежемесячный платёж с помощью кредитного калькулятора</p>
                        <a class="b-btn b-btn_md b-btn_brand b-city-buy__calc-btn" href="{{ route('credit-calculator') }}"><span>Рассчитать платеж</span><img src="/assets/index2024/img/arr-r.svg" alt=""></a>
                        <img class="b-city-buy__preview _one" src="/assets/index2024/img/cityhouse/calc-preview-1.png" alt="">
                        <img class="b-city-buy__preview _two" src="/assets/index2024/img/cityhouse/calc-preview-2.png" alt="">
                    </div>
                </div>
                <div class="b-city-buy__advantages">
                    <article class="b-city-buy__card"><a class="b-city-buy__card-link" href="{{ route('index.credits.index') }}" aria-label="Кредиты"></a><img class="b-city-buy__card-icon" src="/assets/index2024/img/booklet-$.svg" alt="">
                        <h3 class="b-city-buy__card-title">Кредиты</h3>
                        <p class="b-city-buy__card-text">От 3,50% до 25 лет. Первоначальный взнос от 10%</p><span class="b-city-buy__card-btn"><img src="/assets/index2024/img/arr-r-dust.svg" alt=""></span>
                    </article>
                    <article class="b-city-buy__card"><a class="b-city-buy__card-link" href="{{ route('index.purchase.terms.index') }}" aria-label="Рассрочка от застройщика"></a><img class="b-city-buy__card-icon" src="/assets/index2024/img/booklet-60.svg" alt="">
                        <h3 class="b-city-buy__card-title">Рассрочка от застройщика</h3>
                        <p class="b-city-buy__card-text">До 5 лет. Первоначальный взнос от 40%</p><span class="b-city-buy__card-btn"><img src="/assets/index2024/img/arr-r-dust.svg" alt=""></span>
                    </article>
                    <article class="b-city-buy__card"><a class="b-city-buy__card-link" href="{{ route('index.contacts.index') }}" aria-label="Риэлт-услуги"></a><img class="b-city-buy__card-icon" src="/assets/index2024/img/booklet-h.svg" alt="">
                        <h3 class="b-city-buy__card-title">Риэлт-услуги</h3>
                        <p class="b-city-buy__card-text">Быстрый переезд, благодаря «А-100 Риэлт»</p><span class="b-city-buy__card-btn"><img src="/assets/index2024/img/arr-r-dust.svg" alt=""></span>
                    </article>
                </div>
            </div>
        </div>
    </section>

    @if($tabs->isNotEmpty())
        <section class="b-city-features" id="features">
            <div class="b-city-features__hero">
                <img class="b-city-features__hero-bg" src="/assets/index2024/img/cityhouse/features-bg.jpg" alt="{{ $houseType->title }}">
                <div class="b-city-features__hero-content">
                    <span class="b-label-title b-label-title_light-green"><span>Особенности</span></span>
                    <h2 class="b-city-title b-city-title_white b-city-title_center">{{ $houseType->title }}</h2>
                    @if($ca->content_first)
                        <p class="b-city-features__hero-desc">{{ strip_tags($ca->content_first) }}</p>
                    @endif
                    @if($stats->isNotEmpty())
                        <div class="b-city-features__stats">
                            @foreach($stats as $stat)
                                <div class="b-city-features__stat">
                                    <div class="b-city-features__stat-value"><strong>{{ $stat['value'] ?? '' }}</strong>@if(!empty($stat['postfix']))<span>{{ $stat['postfix'] }}</span>@endif</div><span class="b-city-features__stat-label">{{ $stat['title'] ?? '' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($ca->content_last)
                        <p class="b-city-features__hero-note">{{ strip_tags($ca->content_last) }}</p>
                    @endif
                </div>
            </div>
            @if($gallery->isNotEmpty())
                <div class="b-city-features__gallery">
                    <div class="b-city-gallery _top" data-city-gallery>
                        <div class="b-city-gallery__track" data-city-gallery-track>
                            @foreach($gallery as $image)
                                <div class="b-city-gallery__slide"><img src="{{ $image }}" alt="{{ $houseType->title }}"></div>
                            @endforeach
                        </div>
                        <div class="b-city-gallery__controls">
                            <button class="b-city-gallery__btn" type="button" data-city-gallery-prev aria-label="Предыдущее фото"><img src="/assets/index2024/img/arr-l-dust.svg" alt=""></button>
                            <div class="b-city-gallery__counter"><span data-city-gallery-current>01</span><i>&#8286;</i><span data-city-gallery-total>{{ str_pad($gallery->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
                            <button class="b-city-gallery__btn" type="button" data-city-gallery-next aria-label="Следующее фото"><img src="/assets/index2024/img/arr-r-dust.svg" alt=""></button>
                        </div>
                    </div>
                </div>
            @endif
            <div class="l-container b-city-features__body">
                <div class="b-city-features__layout">
                    <aside class="b-city-features__nav">
                        <div class="b-city-features__nav-inner">
                            @foreach($tabs as $tab)
                                <button class="b-city-features__nav-btn {{ $loop->first ? '_active' : '' }}" type="button" data-city-feature-nav="{{ $loop->first ? 'features' : 'feature-'.$loop->index }}">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.99985 10.3116C9.98734 10.3681 9.98132 10.4334 9.97552 10.4884L9.97094 10.5275C9.87023 11.2756 9.69414 12.0047 9.39873 12.7024C9.12224 13.353 8.75451 13.95 8.25462 14.4561C7.76451 14.9526 7.18285 15.3203 6.54808 15.6033C5.91942 15.883 5.25963 16.0621 4.58061 16.1658C4.44267 16.1866 4.30504 16.2009 4.1671 16.2141L4.10759 16.2198C4.01695 16.2286 3.92631 16.2372 3.83568 16.2475C3.80668 16.2503 3.78563 16.2465 3.77159 16.2358C3.75358 16.2223 3.74718 16.198 3.75084 16.1626C3.75599 16.1171 3.76023 16.0716 3.76447 16.0261L3.76457 16.025L3.77281 15.9374C3.78441 15.8113 3.796 15.6853 3.8137 15.5592C3.90495 14.8836 4.07768 14.2298 4.33861 13.5981C4.59953 12.9665 4.9453 12.385 5.41344 11.8821C5.83153 11.4359 6.32195 11.0869 6.86241 10.8104C7.70775 10.3798 8.60679 10.141 9.54644 10.031C9.57482 10.028 9.6032 10.0243 9.63188 10.0206L9.67033 10.0156L9.72862 10.009C9.68193 9.99453 9.63403 9.98635 9.58611 9.9801C9.55071 9.97558 9.51531 9.97212 9.48052 9.96818C8.82683 9.88635 8.18871 9.74193 7.57255 9.50924C6.85296 9.23587 6.1898 8.86491 5.62706 8.33385C5.18395 7.91587 4.82902 7.42554 4.55864 6.87873C4.47044 6.69962 4.3856 6.52043 4.31022 6.33819C4.10301 5.8322 3.95836 5.30728 3.86711 4.76987C3.82805 4.53399 3.80241 4.29439 3.77678 4.05393L3.75389 3.8427C3.74443 3.75467 3.75725 3.74529 3.84514 3.75155C4.0493 3.77039 4.25377 3.78611 4.45793 3.81448C5.32219 3.93699 6.15532 4.17592 6.93474 4.58129C7.38731 4.81701 7.80846 5.10925 8.1762 5.46443C8.62878 5.90131 8.97758 6.41669 9.25103 6.97927C9.56231 7.61722 9.76952 8.28981 9.88915 8.98751C9.92455 9.19241 9.95171 9.39722 9.97887 9.60212L9.99902 9.75126L10.021 9.60366C10.0481 9.39885 10.0753 9.19405 10.1107 8.98914C10.2303 8.29145 10.4375 7.61885 10.7488 6.98088C11.0223 6.41828 11.3711 5.90291 11.8237 5.46603C12.1914 5.11086 12.6125 4.81861 13.0651 4.5829C13.8446 4.17752 14.6776 3.9386 15.5419 3.81609C15.7461 3.7877 15.9505 3.77199 16.1548 3.75315C16.1972 3.7501 16.2219 3.75071 16.2352 3.762C16.2497 3.7742 16.2508 3.79869 16.246 3.84431L16.223 4.05554C16.1975 4.29599 16.1718 4.5356 16.1327 4.77146C16.0415 5.30889 15.8969 5.8338 15.6897 6.33979C15.6143 6.52203 15.5294 6.70123 15.4412 6.88034C15.1708 7.42714 14.8159 7.91751 14.3728 8.33549C13.8101 8.86654 13.1469 9.23741 12.4273 9.51087C11.8111 9.74347 11.173 9.88799 10.5193 9.96972C10.4375 9.97914 10.3527 9.98539 10.2712 10.0106C10.303 10.0138 10.3338 10.0177 10.3643 10.0217L10.368 10.0222C10.3967 10.0259 10.425 10.0295 10.4534 10.0325C11.3931 10.1425 12.2921 10.3814 13.1374 10.812C13.6779 11.0886 14.1683 11.4375 14.5864 11.8838C15.0546 12.3865 15.4003 12.968 15.6612 13.5996C15.9222 14.2315 16.0949 14.8851 16.1861 15.5609C16.1962 15.6331 16.2045 15.7053 16.2118 15.7774C16.2173 15.8313 16.2222 15.8851 16.2271 15.939C16.2341 16.0141 16.2408 16.0891 16.249 16.1642C16.2521 16.1943 16.2478 16.2165 16.2352 16.2307C16.2219 16.2463 16.1987 16.2524 16.1642 16.2491C16.0735 16.2389 15.9829 16.2302 15.8923 16.2215L15.8327 16.2158C15.6949 16.2025 15.5572 16.1883 15.4193 16.1674C14.7402 16.0637 14.0804 15.8846 13.4518 15.6048C12.817 15.3219 12.2353 14.9542 11.7452 14.4577C11.2454 13.9516 10.8776 13.3545 10.6011 12.704C10.3057 12.0064 10.1296 11.2772 10.0289 10.5291L10.0243 10.49C10.0185 10.435 10.0124 10.3697 9.99985 10.3116Z" fill="currentColor"></path>
                                    </svg>
                                    <span>{{ $tab['title'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </aside>
                    <div class="b-city-features__right">
                        @foreach($tabs as $tab)
                            <article class="b-city-feature {{ $loop->first ? '_open' : '' }}" id="{{ $loop->first ? 'features' : 'feature-'.$loop->index }}" data-city-feature>
                                <button class="b-city-feature__head" type="button" data-city-feature-toggle aria-expanded="{{ $loop->first ? 'true' : 'false' }}"><span class="b-city-feature__title">{{ $tab['title'] }}</span><span class="b-city-feature__toggle"></span></button>
                                <div class="b-city-feature__body">
                                    @if($loop->first && $featureImages->isNotEmpty())
                                        <div class="b-city-gallery _inline" data-city-gallery>
                                            <div class="b-city-gallery__track" data-city-gallery-track>
                                                @foreach($featureImages as $image)
                                                    <div class="b-city-gallery__slide">
                                                        <img src="{{ $image }}" alt="{{ $tab['title'] }}">
                                                        <a class="b-city-gallery__zoom" href="{{ $image }}" data-fancybox="feature-main" aria-label="Увеличить">
                                                            <svg class="icon icon-loupe ">
                                                                <use xlink:href="/img/sprite.svg#loupe"></use>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="b-city-gallery__controls">
                                                <div class="b-city-gallery__counter"><span data-city-gallery-current>01</span><i>&#8286;</i><span data-city-gallery-total>{{ str_pad($featureImages->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
                                                <div class="b-city-gallery__nav">
                                                    <button class="b-city-gallery__btn" type="button" data-city-gallery-prev aria-label="Предыдущее фото"><img src="/assets/index2024/img/arr-l-dust.svg" alt=""></button>
                                                    <button class="b-city-gallery__btn" type="button" data-city-gallery-next aria-label="Следующее фото"><img src="/assets/index2024/img/arr-r-dust.svg" alt=""></button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="b-city-feature__text">
                                        {!! $tab['content'] !!}
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($hasGenplanMap)
        <section class="b-city-genplan" id="genplan">
            <div class="l-container">
                <div class="b-city-genplan__head">
                    <span class="b-label-title b-label-title_light-green"><span>Генплан</span></span>
                    <h2 class="b-city-title b-city-title_white b-city-title_center">Генплан и инфраструктура</h2>
                </div>
                <div class="b-city-genplan__map-area">
                    <div class="b-city-genplan__tabs">
                        <button class="b-city-genplan__tab _active" type="button" data-city-map-tab="cityhouse">{{ $houseType->title }}</button><i class="b-city-genplan__tabs-sep"></i>
                        <button class="b-city-genplan__tab" type="button" data-city-map-tab="overview">Общий Генплан</button>
                    </div>
                    <div class="b-city-genplan__map" data-city-current-house="{{ $houseType->houseNumber }}">
                        <div class="b-map-inner" id="map-inner" data-img-path="/assets/map"></div>
                        <div class="b-city-genplan__zoom">
                            <button class="b-city-genplan__zoom-btn" type="button" data-zoom-out="true" data-city-map-zoom-out aria-label="Уменьшить">
                                <svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 10H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            </button>
                            <button class="b-city-genplan__zoom-btn" type="button" data-zoom-in="true" data-city-map-zoom-in aria-label="Увеличить">
                                <svg class="icon" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 10H16M10 4V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            </button>
                        </div>
                        <div class="b-city-genplan__panel" data-city-map-panel>
                            <div class="b-city-genplan__panel-head"><span>Объекты на<br>генплане</span>
                                <button class="b-city-genplan__panel-close" type="button" data-city-map-panel-close aria-label="Закрыть">
                                    <svg class="icon" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 1L13 13M13 1L1 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                </button>
                            </div>
                            <label class="b-city-genplan__switch-row"><span>Все ситихаусы</span>
                                <input type="checkbox" name="map-cityhouses" data-city-map-cityhouses><span class="b-city-genplan__switch"></span>
                            </label>
                            <label class="b-city-genplan__switch-row"><span>Инфраструктура</span>
                                <input type="checkbox" name="map-infra" checked data-city-map-infra><span class="b-city-genplan__switch"></span>
                            </label>
                        </div>
                        <button class="b-city-genplan__panel-open" type="button" data-city-map-panel-open aria-label="Открыть фильтр">
                            <svg class="icon icon-filter ">
                                <use xlink:href="/assets/index2024/img/sprite.svg#filter"></use>
                            </svg>
                        </button>
                        <div class="b-city-genplan__plan b-s-plan-map" data-city-map-plan>
                            <button class="b-btn-circle b-btn-circle_md b-btn-circle_l-beige b-s-plan-map__back" type="button" data-city-plan-back aria-label="Назад">
                                <img class="b-btn-circle__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="">
                            </button>
                            <div class="b-city-genplan__plan-map" data-city-map-plan-map data-img-path="/assets/map"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="b-city-parking" id="parking">
            @if($parking)
            <div class="l-container-fix">
                <h2 class="b-city-title b-city-parking__title"><span class="b-city-title__beige">Парковочные</span><br class="b-city-mobile-br"><span class="b-city-title__gray"> места</span></h2>
            </div>
            <div class="l-container-fix b-city-parking__wrap">
                <div class="b-city-parking__card">
                    <div class="b-city-parking__bg"></div>
                    <div class="b-city-parking__content">
                        <h3 class="b-city-parking__card-title">{{ $parking->title }}</h3>
                        @php
                            $parkingText = optional($parking->custom_attributes)->contents;
                        @endphp
                        @if(is_string($parkingText) && $parkingText !== '')
                            <p class="b-city-parking__card-text">{!! strip_tags($parkingText, '<br>') !!}</p>
                        @endif
                        <a class="b-btn b-btn_md b-btn_dust b-city-parking__btn" href="{{ $parking->href }}"><span>Подробнее о паркинге</span><img src="/assets/index2024/img/arr-r.svg" alt=""></a>
                    </div>
                    <div class="b-city-parking__popover">
                        <div class="b-city-parking__summary">
                            <div class="b-city-parking__summary-col"><span class="b-city-parking__summary-label">Паркинг</span><strong class="b-city-parking__summary-value">{{ $houseType->houseNumber }}</strong></div>
                            <div class="b-city-parking__summary-sep"></div>
                            <div class="b-city-parking__summary-col"><span class="b-city-parking__summary-label">Этажей</span><strong class="b-city-parking__summary-value">{{ $parkingLevelsCount }}</strong></div>
                        </div>
                        <div class="b-city-parking__rows">
                            <div class="b-city-parking__row"><span>Всего мест</span><strong>{{ $parkingTotal }}</strong></div><i class="b-city-parking__row-sep"></i>
                            <div class="b-city-parking__row"><span>В продаже</span><strong>{{ $parkingSelling }}</strong></div>
                        </div><a class="b-city-parking__popover-btn" href="{{ $parking->href }}"><span>Выбрать место</span><img src="/assets/index2024/img/arrow-right-line.svg" alt=""></a>
                    </div>
                </div>
            </div>
            @endif
        </section>

    @if($otherCityhouses->isNotEmpty())
        <section class="b-city-others" id="others">
            <div class="l-container-fix b-city-others__wrap">
                <h2 class="b-city-title b-city-others__title"><span class="b-city-title__beige">Другие</span><span class="b-city-title__gray"> Ситихаусы в продаже</span></h2>
                <div class="b-city-others__list">
                    @foreach($otherCityhouses as $otherHouse)
                        @php
                            $otherImage = optional($otherHouse->mainImage)->getUrl('preview');
                        @endphp
                        <a class="b-city-other-item" href="{{ $otherHouse->href }}">
                            <div class="b-city-other-item__img-wrap"><img class="b-city-other-item__img" src="{{ $otherImage }}" alt="{{ $otherHouse->title }}"></div>
                            <div class="b-city-other-item__content">
                                <div class="b-city-other-item__head">
                                    <h3 class="b-city-other-item__title">{{ $otherHouse->title }}</h3>
                                    @if($otherHouse->apartments_min_price_m > 0)
                                        <span class="b-label-title b-label-title_beige b-label-title_sm b-city-other-item__badge">ОТ ${{ number_format($otherHouse->apartments_min_price_m, 0, '', ' ') }}/М²</span>
                                    @endif
                                </div><i class="b-city-other-item__line"></i>
                                <div class="b-city-other-item__info">
                                    @if($otherHouse->quarterTitle)
                                        <div class="b-city-other-item__info-col"><span class="b-city-other-item__info-label">Квартал:</span><span class="b-city-other-item__info-value">{{ $otherHouse->quarterTitle }}</span></div>
                                    @endif
                                    @if(optional($otherHouse->custom_attributes)->finish_date_str)
                                        <div class="b-city-other-item__info-col"><span class="b-city-other-item__info-label">Дата сдачи:</span><span class="b-city-other-item__info-value">{{ $otherHouse->custom_attributes->finish_date_str }}</span></div>
                                    @endif
                                    <div class="b-city-other-item__info-col"><span class="b-city-other-item__info-label">Доступно:</span><span class="b-city-other-item__info-value">{{ $otherHouse->apartments_ct }} {{ trans_choice('квартира|квартиры|квартир', $otherHouse->apartments_ct) }}</span></div>
                                </div>
                            </div><span class="b-city-other-item__btn-wrap" aria-hidden="true"><span class="b-city-other-item__btn"><span>Смотреть</span><img src="/assets/index2024/img/arrow-right-line.svg" alt=""></span></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('index2024.partials.callback')

    @include('index2024.partials.construction_progress')
    <style>
        .b-s-tour-more::after{
            background-image: linear-gradient(to bottom,rgba(51,51,54,0) 0,rgba(51,51,54,.64) 32%,#333336 100%);
        }
    </style>

    <div class="im-popups">
        <div class="im-popup im-popup_full" id="house_item" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup b-popup_no-pads"><a class="b-popup__close">&#10008;</a>
                    <section class="b-s-presintation mb-none" data-presintation-popup="true" data-apart-static-tooltip="true">
                        <div class="b-s-presintation__apartments-wrap">
                            <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
                                <img class="b-s-presintation__img b-s-presintation__img_max-height-none" src="{{ $heroImage }}" alt="{{ $houseType->title }}">
                                @if($floors->isNotEmpty())
                                    <svg class="b-s-presintation__svg-house" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        @foreach($floors as $floor)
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
                                <span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="/assets/index2024/img/arr-l-dust.svg"></span>
                                <span class="b-animated-arrows__sep"></span>
                                <span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="/assets/index2024/img/arr-r-dust.svg"></span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    @if($hasEasyFinder)
        @push('styles')
            <link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/custom/easy-finder.css') }}">
        @endpush
        @push('scripts')
            @include('index2024.search.partials.easy-finder-modal', ['easyFinder' => $easyFinder])
            <script src="{{ timed_asset('/assets/index2024/js/custom/easy-finder.js') }}" defer></script>
        @endpush
    @endif

    @prepend('scripts')
        <script>
            window.CityInfrastructureCategories = JSON.parse(@json($infrastructureCategoriesJson ?? '[]'));
            var quartersData = JSON.parse(@json($quartersDataJson ?? '[]'));
            var pointsData = JSON.parse(@json($overviewPointsDataJson ?? '[]'));
            var innerMapPoints = JSON.parse(@json($mapPointsDataJson ?? '[]'));
        </script>
    @endprepend
@endsection

@push('page_scripts')
    <script src="{{ timed_asset('/assets/index2024/js/cityhouse.js') }}"></script>
@endpush

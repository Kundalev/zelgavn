@extends('index2024.layouts.layout', ['body_class' => 'p-property-listings"'])

@section('content')
        <div class="l-container">
            {{ Breadcrumbs::render('realty.search') }}
            <div class="b-personal-selection d-md-none">
                <div class="b-personal-selection__left">
                    <svg class="icon icon-user ">
                        <use xlink:href="img/sprite.svg#user"></use>
                    </svg>
                    <p>Закажите персональный подбор недвижимости</p>
                </div><a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn snow-bg snow-top-first" im-popup-link" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
            </div>
            <form class="b-property-filter" data-accordion="parent" action="{{ route('index.realty.search.index') }}" method="GET" data-js-api="realty-search">
                <div class="b-property-filter__visible-wrap">
                    <div class="b-property-filter__col">
                        <label class="b-label">Тип дома</label>
                        <div class="b-dropdown" data-dropdown="true">
                            <input type="hidden" name="realty_types[]" value="{{ in_array('any', request()->input('realty_types', [])) ? 'any' : (request()->input('realty_types.0') ?? 'any') }}" data-reset_value="any">
                            <div class="b-dropdown__input" data-dropdown-input="true">
                                <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                    @php
                                        $selectedValues = request()->input('realty_types', []);
                                        if(empty($selectedValues) || in_array('any', $selectedValues)) {
                                            echo 'Все варианты';
                                        } else {
                                            $firstSelected = $selectedValues[0] ?? 'any';
                                            $selectedType = $filters['realtyTypes']->firstWhere('id', $firstSelected);
                                            echo $selectedType ? $selectedType->title : 'Все варианты';
                                        }
                                    @endphp
                                </span>
                            </div>
                            <div class="b-dropdown__container">
                                <a class="b-dropdown__link {{ empty(request()->input('realty_types')) || in_array('any', request()->input('realty_types', [])) ? 'is-active' : '' }}"
                                   data-dropdown-link="true"
                                   data-value="any">
                                    Все варианты
                                </a>

                                @foreach($filters['realtyTypes'] as $realtyType)
                                    <a class="b-dropdown__link {{ in_array($realtyType->id, request()->input('realty_types', [])) ? 'is-active' : '' }}"
                                       data-dropdown-link="true"
                                       data-value="{{ $realtyType->id }}">
                                        {{ $realtyType->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="b-property-filter__col">
                        <label class="b-label">Количество комнат
                        </label>
                        <div class="b-row-checkboxes gap-4">
                            @foreach($filters['rooms'] as $room)
                                <div class="b-checkbox-custom">
                                    <input class="b-checkbox-custom__input" type="checkbox" id="room_{{ $room }}" name="rooms[]" value="{{ $room }}" {{ in_array($room , request()->input('rooms', [])) ? 'checked' : '' }}/>
                                    <label class="b-checkbox-custom__label b-checkbox-custom__label_md b-checkbox-custom__label_number" for="room_{{ $room }}">{{ $room }}</label>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <div class="b-property-filter__col">
                        <label class="b-label">Площадь, м²
                        </label>
                        <div class="b-range b-range_property" data-min="1" data-max="{{ $filters['square']['max'] }}" data-min-start="{{ request()->input('min_square', $filters['square']['min']) }}" data-max-start="{{ request()->input('max_square', $filters['square']['max']) }}" data-range="true">
                            <div data-range-slide="true"></div>
                            <div class="b-range__content">
                                <div class="b-range__wrap">
                                    <span class="b-range__prefix">от</span>
                                    <span class="b-range__text-value" data-range="text_value_1">1</span>
                                    <input class="b-input" data-range="input_1" name="min_square" data-default="1" type="text" inputmode="numeric"/>
                                </div>
                                <div class="b-range__wrap">
                                    <span class="b-range__prefix">до</span>
                                    <span class="b-range__text-value" data-range="text_value_2">{{ $filters['square']['max'] }}</span>
                                    <input class="b-input" data-range="input_2" name="max_square" data-default="{{ request()->input('max_square', $filters['square']['max']) }}" type="text" inputmode="numeric"/>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="b-property-filter__col">
                        <label class="b-label">Стоимость квартиры</label>
                        @if($filters['prices'] && !empty($filters['prices']['usd']['min']))
                            <div class="b-property-filter__cost-wrap">
                                <div class="b-range b-range_property"
                                    data-range="true"
                                    data-min="{{ $filters['prices'][request()->input('currency', 'byn')]['min'] }}"
                                    data-max="{{ $filters['prices'][request()->input('currency', 'byn')]['max'] }}"
                                    data-min-start="{{ request()->input('price_m_min', $filters['prices'][request()->input('currency', 'byn')]['min']) }}"
                                    data-max-start="{{ request()->input('price_m_max', $filters['prices'][request()->input('currency', 'byn')]['max']) }}"
                                    data-currency="{{ request()->input('currency', 'byn') == 'byn' ? 'byn' : 'usd' }}">
                                    <div data-range-slide="true"></div>
                                    <div class="b-range__content">
                                        <div class="b-range__wrap b-range__label">
                                            <span class="b-range__prefix">от</span>
                                            <span class="b-range__text-value" data-range="text_value_1">{{ request()->input('price_m_min', $filters['prices'][request()->input('currency', 'byn')]['min']) }}</span>
                                            <input class="b-input"
                                                data-range="input_1"
                                                name="price_m_min"
                                                data-default="0"
                                                inputmode="numeric"
                                                type="text"
                                                value="{{ request()->input('price_m_min', $filters['prices'][request()->input('currency', 'byn')]['min']) }}"/>
                                            <span class="b-range__text" data-range="text_1">-</span>
                                        </div>
                                        <div class="b-range__wrap b-range__label">
                                            <span class="b-range__prefix">до</span>
                                            <span class="b-range__text-value" data-range="text_value_2">{{ request()->input('price_m_max', $filters['prices'][request()->input('currency', 'byn')]['max']) }}</span>
                                            <input class="b-input"
                                                data-range="input_2"
                                                name="price_m_max"
                                                data-default="1000"
                                                inputmode="numeric"
                                                type="text"
                                                value="{{ request()->input('price_m_max', $filters['prices'][request()->input('currency', 'byn')]['max']) }}"/>
                                            <span class="b-range__text" data-range="text_2">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="b-dropdown" data-dropdown="true">
                                    <input type="hidden"
                                        name="currency"
                                        value="{{ request()->input('currency', 'byn') }}"
                                        data-reset_value="byn">
                                    <div class="b-dropdown__input" data-dropdown-input="true">
                                        <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                            {{ request()->input('currency', 'byn') == 'byn' ? 'BYN' : '$' }}
                                        </span>
                                    </div>
                                    <div class="b-dropdown__container">
                                        <a class="b-dropdown__link"
                                        data-dropdown-link="true"
                                        data-value="byn"
                                        data-min="{{ $filters['prices']['byn']['min'] }}"
                                        data-max="{{ $filters['prices']['byn']['max'] }}"
                                        data-min-start="{{ request()->input('price_m_min', $filters['prices']['byn']['min']) }}"
                                        data-max-start="{{ request()->input('price_m_max', $filters['prices']['byn']['max']) }}">
                                            <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_4017_15819)">
                                                    <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_4017_15819">
                                                        <rect width="10" height="12" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </a>
                                        
                                        <a class="b-dropdown__link"
                                        data-dropdown-link="true"
                                        data-value="usd"
                                        data-min="{{ $filters['prices']['usd']['min'] }}"
                                        data-max="{{ $filters['prices']['usd']['max'] }}"
                                        data-min-start="{{ request()->input('price_m_min', $filters['prices']['usd']['min']) }}"
                                        data-max-start="{{ request()->input('price_m_max', $filters['prices']['usd']['max']) }}">$</a>

                                        <a class="b-dropdown__link"
                                        data-dropdown-link="true"
                                        data-value="rub"
                                        data-min="{{ $filters['prices']['rub']['min'] }}"
                                        data-max="{{ $filters['prices']['rub']['max'] }}"
                                        data-min-start="{{ request()->input('price_m_min', $filters['prices']['rub']['min']) }}"
                                        data-max-start="{{ request()->input('price_m_max', $filters['prices']['rub']['max']) }}">
                                            <svg class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            @include('index2024.partials.unavailable-price-range')
                        @endif
                    </div>
                </div>
                <div class="b-property-filter__hidden-wrap" data-accordion="content">
                    <div class="b-property-filter__hidden-grid">
                        <div class="b-property-filter__col">
                            <label class="b-label">Этаж
                            </label>
                            <div class="b-range b-range_property"
                                 data-min="{{ min($filters['floors']) }}"
                                 data-max="{{ max($filters['floors']) }}"
                                 data-min-start="{{ min(request()->input('floors', [min($filters['floors'])])) }}"
                                 data-max-start="{{ max(request()->input('floors', [max($filters['floors'])])) }}"
                                 data-range="true"
                                 data-floors="true">

                                <div data-range-slide="true"></div>
                                <div class="b-range__content">
                                    <div class="b-range__wrap">
                                        <span class="b-range__prefix">от</span>
                                        <span class="b-range__text-value" data-range="text_value_1">
                                            {{ min(request()->input('floors', [min($filters['floors'])])) }}
                                        </span>
                                        <input class="b-input" data-range="input_1" data-default="{{ min($filters['floors']) }}" type="text" inputmode="numeric"/>
                                    </div>
                                    <div class="b-range__wrap">
                                        <span class="b-range__prefix">до</span>
                                        <span class="b-range__text-value" data-range="text_value_2">
                                            {{ max(request()->input('floors', [max($filters['floors'])])) }}
                                        </span>
                                        <input class="b-input" data-range="input_2" data-default="{{ max($filters['floors']) }}" type="text" inputmode="numeric"/>
                                    </div>
                                </div>

                                <div class="floors-hidden-inputs">
                                    @php
                                        $selectedFloors = request()->input('floors', []);
                                        $minFloor = $selectedFloors ? min($selectedFloors) : min($filters['floors']);
                                        $maxFloor = $selectedFloors ? max($selectedFloors) : max($filters['floors']);
                                    @endphp

                                    @for($i = $minFloor; $i <= $maxFloor; $i++)
                                        <input type="hidden" name="floors[]" value="{{ $i }}"
                                            {{ in_array($i, $selectedFloors) ? '' : 'disabled' }}>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <div class="b-property-filter__col">
                            <label class="b-label">Отделка</label>
                            <div class="b-dropdown" data-dropdown="true">
                                <input type="hidden" name="decorations[]" value="{{ in_array('any', request()->input('decorations', [])) ? 'any' : (request()->input('decorations.0') ?? 'any') }}" data-reset_value="any">
                                <div class="b-dropdown__input" data-dropdown-input="true">
                                <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                    @php
                                        $selectedValues = request()->input('decorations', []);
                                        if(empty($selectedValues) || in_array('any', $selectedValues)) {
                                            echo 'Все варианты';
                                        } else {
                                            $firstSelected = $selectedValues[0] ?? 'any';
                                            $selectedDecoration = $filters['apartmentDecorations']->firstWhere('id', $firstSelected);
                                            echo $selectedDecoration ? $selectedDecoration->title : 'Все варианты';
                                        }
                                    @endphp
                                </span>
                                </div>
                                <div class="b-dropdown__container">
                                    <a class="b-dropdown__link {{ empty(request()->input('decorations')) || in_array('any', request()->input('decorations', [])) ? 'is-active' : '' }}"
                                       data-dropdown-link="true"
                                       data-value="any"
                                       data-text="Все варианты">
                                        Все варианты
                                    </a>

                                    @if($filters['apartmentDecorations']->isNotEmpty())
                                        @foreach($filters['apartmentDecorations'] as $decoration)
                                            <a class="b-dropdown__link {{ in_array($decoration->id, request()->input('decorations', [])) ? 'is-active' : '' }}"
                                               data-dropdown-link="true"
                                               data-value="{{ $decoration->id }}"
                                               data-text="{{ $decoration->title }}">
                                                {{ $decoration->title }}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div class="b-checkbox b-checkbox_second">
                                <input class="b-checkbox__input" type="checkbox" id="ready-apartments" name="is_finished" value="1" {{ request()->input('is_finished') ? 'checked' : '' }}/>
                                <label class="b-checkbox__label" for="ready-apartments">Готовые квартиры</label>
                            </div>
                        </div>

                        <div class="b-property-filter__col">
                            <label class="b-label">Вид из окон</label>
                            <div class="b-dropdown" data-dropdown="true">
                                <input type="hidden" name="window_views[]" value="{{ in_array('any', request()->input('window_views', [])) ? 'any' : (request()->input('window_views.0') ?? 'any') }}" data-reset_value="any">
                                <div class="b-dropdown__input" data-dropdown-input="true">
                                    <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                        @php
                                            $selectedValues = request()->input('window_views', []);
                                            if(empty($selectedValues) || in_array('any', $selectedValues)) {
                                                echo 'Все варианты';
                                            } else {
                                                $firstSelected = $selectedValues[0] ?? 'any';
                                                $selectedWindowView = $filters['windowViews']->firstWhere('id', $firstSelected);
                                                echo $selectedWindowView ? $selectedWindowView->title : 'Все варианты';
                                            }
                                        @endphp
                                    </span>
                                </div>
                                <div class="b-dropdown__container">
                                    <a class="b-dropdown__link {{ empty(request()->input('window_views')) || in_array('any', request()->input('window_views', [])) ? 'is-active' : '' }}"
                                    data-dropdown-link="true"
                                    data-value="any"
                                    data-text="Все варианты">
                                        Все варианты
                                    </a>

                                    @if(!empty($filters['windowViews']) && $filters['windowViews']->isNotEmpty())
                                        @foreach($filters['windowViews'] as $windowView)
                                            <a class="b-dropdown__link {{ in_array($windowView->id, request()->input('window_views', [])) ? 'is-active' : '' }}"
                                            data-dropdown-link="true"
                                            data-value="{{ $windowView->id }}"
                                            data-text="{{ $windowView->title }}">
                                                {{ $windowView->title }}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>                        
                    </div>

                    <div class="b-property-filter__hidden-grid_full">
                        <div class="b-property-filter__col">
                            <label class="b-label">Дополнительно
                            </label>
                            <div class="b-row-checkboxes gap-4">
                                @if($filters['apartmentTypes']->isNotEmpty())
                                    @foreach($filters['apartmentTypes'] as $type)
                                        <div class="b-checkbox-custom">
                                            <input class="b-checkbox-custom__input" type="checkbox" id="type_{{ $type->id }}" name="types[]" value="{{ $type->id }}" {{ in_array($type->id , request()->input('types', [])) ? 'checked' : '' }}/>
                                            <label class="b-checkbox-custom__label b-checkbox-custom__label_md" for="type_{{ $type->id }}">{{ $type->short_title ?? $type->title }}</label>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="b-checkbox b-checkbox_second"> 
                        <input class="b-checkbox__input" type="checkbox" name="booked" id="do-not-show-booked" value="1"/>
                        <label class="b-checkbox__label" for="do-not-show-booked">Не показывать забронированные
                        </label>
                    </div>
                </div>
                <div class="b-property-filter__btns{{ config('easy_finder.enabled') && !empty($easyFinder) ? ' ef-btns' : '' }}">
                    <button class="b-btn b-btn_lg b-btn_outline-light-green b-property-filter__all-filter" type="button" data-accordion="button" data-change-state="true"> <span data-text="Свернуть фильтры">Все фильтры</span><img class="b-btn__chevron-down" src="./img/chevron-down.svg" alt="" role="presentation"/>
                    </button>
                    @if(config('easy_finder.enabled') && !empty($easyFinder))
                    <button class="b-btn b-btn_lg b-btn_outline-light-green b-property-filter__all-filter ef-trigger" type="button" data-easy-finder-open aria-haspopup="dialog" aria-controls="easy-finder-modal">
                        <svg class="ef-trigger__icon" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8 2.5c.55 3.2 2.3 4.95 5.5 5.5-3.2.55-4.95 2.3-5.5 5.5-.55-3.2-2.3-4.95-5.5-5.5 3.2-.55 4.95-2.3 5.5-5.5Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><path d="M15 11.5c.27 1.45 1.05 2.23 2.5 2.5-1.45.27-2.23 1.05-2.5 2.5-.27-1.45-1.05-2.23-2.5-2.5 1.45-.27 2.23-1.05 2.5-2.5Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
                        <span>Простой подбор</span>
                    </button>
                    @endif
                    <button class="b-btn b-btn_lg b-btn_transparent b-property-filter__reset" type="reset" data-reset-form="true">Сбросить
                    </button>

                    <button class="b-btn b-btn_lg b-btn_dust b-property-filter__submit snow-bg snow-top-first" type="submit">
                    </button>

                </div>

                 <input type="hidden" name="hous_type_id" value="{{ request()->input('hous_type_id', '') }}">
            </form>
        </div>
        @if(config('easy_finder.enabled') && !empty($easyFinder))
            @push('styles')
                <link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/custom/easy-finder.css') }}">
            @endpush
            @push('scripts')
                @include('index2024.search.partials.easy-finder-modal', ['easyFinder' => $easyFinder])
                <script src="{{ timed_asset('/assets/index2024/js/custom/easy-finder.js') }}" defer></script>
            @endpush
        @endif
        <section class="b-s-property-listings">
            <div class="l-container">
                <div class="b-s-property-listings__sort-wrap">
                    <div class="b-s-property-listings__sort-left">
                        <div class="b-dropdown b-dropdown_sort" data-dropdown="true" data-sort-by>
                            <input type="hidden" value="{{ request()->input('sort_value') }}">
                            <div class="b-dropdown__input" data-dropdown-input="true">
                                <span class="b-dropdown__input-text" data-dropdown-input-text="true">
                                    @php
                                        $sortText = 'Сортировать';
                                        
                                        // Проверяем, есть ли параметры сортировки в URL
                                        if (request()->has('sort_field') && request()->has('sort_order')) {
                                            $sortField = request()->input('sort_field');
                                            $sortOrder = request()->input('sort_order');
                                            
                                            if ($sortField == 'price' && $sortOrder == 'asc') {
                                                $sortText = 'Сначала дешевле';
                                            } elseif ($sortField == 'price' && $sortOrder == 'desc') {
                                                $sortText = 'Сначала дороже';
                                            } elseif ($sortField == 'square_value' && $sortOrder == 'asc') {
                                                $sortText = 'Сначала с меньшей площадью';
                                            } elseif ($sortField == 'square_value' && $sortOrder == 'desc') {
                                                $sortText = 'Сначала с большей площадью';
                                            }
                                        }
                                    @endphp
                                    {{ $sortText }}
                                </span>
                            </div>
                            <div class="b-dropdown__container">
                                <a class="b-dropdown__link js-search-sort {{ request()->input('sort_field') == 'price' && request()->input('sort_order') == 'asc' ? 'is-active' : '' }}" 
                                   data-field="price" data-sort="asc" data-dropdown-link="true" data-value="0">Сначала дешевле</a>
                                <a class="b-dropdown__link js-search-sort {{ request()->input('sort_field') == 'price' && request()->input('sort_order') == 'desc' ? 'is-active' : '' }}" 
                                   data-field="price" data-sort="desc" data-dropdown-link="true" data-value="1">Сначала дороже</a>
                                <a class="b-dropdown__link js-search-sort {{ request()->input('sort_field') == 'square_value' && request()->input('sort_order') == 'asc' ? 'is-active' : '' }}" 
                                   data-field="square_value" data-sort="asc" data-dropdown-link="true" data-value="2">Сначала с меньшей площадью</a>
                                <a class="b-dropdown__link js-search-sort {{ request()->input('sort_field') == 'square_value' && request()->input('sort_order') == 'desc' ? 'is-active' : '' }}" 
                                   data-field="square_value" data-sort="desc" data-dropdown-link="true" data-value="3">Сначала с большей площадью</a>
                            </div>
                        </div>
                        
                    </div>
                    <div class="b-personal-selection d-max-sm-none">
                        <div class="b-personal-selection__left">
                            <svg class="icon icon-user ">
                                <use xlink:href="img/sprite.svg#user"></use>
                            </svg>
                            <p>Закажите персональный подбор недвижимости</p>
                        </div>
                        <a class="b-btn b-btn_lg b-btn_brand b-btn_full im-popup-link snow-bg snow-top-first" data-href="{{ route('index.popup', 'selection') }}" data-form_name="Форма персональный подбор">Персональный подбор</a>
                    </div>
                </div>
                <div class="b-property-listings">
                    @if($apartments->isNotEmpty())
                        @include('index2024.apartments.card', ['apartments' => $apartments])
                    @else
                        <div></div>
                    @endif
                </div>

                <div id="loading" style="display: none; text-align: center; padding: 40px 0;">
                    <div class="preloader" style="width: 50px; height: 50px; margin: 0 auto; position: relative;">
                        <div style="position: absolute; width: 100%; height: 100%; border: 4px solid #f3f3f3; border-top: 4px solid #4a6244; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                    </div>
                    <p style="margin-top: 15px; color: #4a6244; font-weight: 500;">Загружаем ещё варианты...</p>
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


            </div>
        </section>
    </div>
        <svg height="0">
        <filter id="blur">
            <feGaussianBlur stdDeviation="6"></feGaussianBlur>
        </filter>
        <mask id="blur-fade" maskUnits="objectBoundingBox" maskContentUnits="objectBoundingBox">
            <linearGradient id="blur-gradient" gradientUnits="objectBoundingBox" x1="0" y1="1" x2="0" y2="0">
                <stop stop-color="white" stop-opacity="1" offset="0.3"></stop>
                <stop stop-color="white" stop-opacity="0" offset="1"></stop>
            </linearGradient>
            <rect x="0" y="0" width="1" height="1" fill="url(#blur-gradient)"></rect>
        </mask>
    </svg><a class="b-btn b-btn_scroll-up b-btn_brand" data-scroll-up="true"><img src="../img/arrow-up.svg"></a>
    <div class="im-popups">
        <div class="im-popup" id="popup" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup"><a class="b-popup__close">&#10008;</a><span class="b-title-2 b-popup__title">Title</span>
                    <form class="b-form b-popup__form">
                        <label class="b-label b-form__label">label
                        </label><input class="b-input b-form__input" type="text"/>
                        <label class="b-label b-form__label">label
                        </label><textarea class="b-textarea b-form__input" rows="4"></textarea>
                        <label class="b-label b-form__label">label
                        </label>
                        <select class="b-select b-form__input">
                            <option>select</option>
                            <option>select</option>
                            <option>select</option>
                        </select>
                        <div class="b-form__btn-wrap">
                            <button class="b-btn b-btn_md" type="submit">Отправить
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="im-popup" id="feedback-success" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup b-popup_feedback-success"><img class="b-popup__img-mark-ball" src="./img/mark-ball-green.svg" alt="" role="presentation"/><span class="b-title-3 b-popup__title text-green text-center">Ваша заявка успешно отправлена!</span>
                    <div class="text-center">
                        <p>Ближайшее время с вами <br /> свяжется наш менеджер</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="im-popup im-popup_full" id="house_item" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup b-popup_no-pads"><a class="b-popup__close">&#10008;</a>
                    <section class="b-s-presintation mb-none" data-presintation-popup="true" data-apart-static-tooltip="true">
                        <div class="b-s-presintation__apartments-wrap">
                            <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none" src="./img/cityhouse.png" alt="" role="presentation"/><svg class="b-s-presintation__svg-house" width="1906" height="701" viewBox="0 0 1906 701" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1800 658V552.5L1645.5 588.5L1430 566V573L1412.5 575.5L1331 566V556.5L1312.5 554V559.5L1296 563L1224.5 554V546.5L1093 533V606L1073 610V639.5L1167 657L1243 643L1416 675V701H1683.5L1800 658Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1799.5 554.5V461.5L1646 474L1487.5 471.5V477H1471L1380 474L1311.5 471.5H1295.5L1224.5 468.5V462.5L1093 458V533L1224.5 546V554.5L1295.5 562.5L1311.5 560.5V554.5L1330 557.5V566.5L1414.5 576L1431.5 572.5V566.5L1648.5 590L1799.5 554.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1798.5 461.5V377.5V376L1646 359L1429.5 370.5V376.5H1413.5L1329.5 379V374.5H1311V380.5H1295.5L1225.5 383.5V379L1093.5 384.5V458.5L1225.5 462.5V468.5L1295.5 471H1311L1471 477.5H1487V471L1648 475L1798.5 461.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1797.5 374V288L1646.5 245L1486.5 263.5V271.5L1396 281L1381.5 280L1380.5 277.5L1348 281L1312 285V292L1242.5 299.5L1225.5 298V295.5L1093.5 312V384L1225.5 379V383.5L1310.5 380.5V374H1330.5V379L1429.5 376.5V369.5L1646.5 359L1797.5 374Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1796.5 287V200.5L1645.5 130L1429 173V180L1346.5 195.5L1331 192L1312 195.5V202.5L1243.5 215L1226 212L1093.5 238V312L1226 295.5V297.5L1241.5 299.5L1312 291.5V285L1381.5 277.5V279L1396.5 282.5L1487.5 272V264L1645.5 245.5L1796.5 287Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1797.5 200V111L1645.5 15.5L1093.5 164V238.5L1226 211.5L1243 215L1311.5 202V195.5L1331 191.5L1346.5 195.5L1430 180V172L1645.5 130L1797.5 200Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1092.5 606.5V532.5L1053 527.5L982 532.5V541.5L927 546.5L912.5 544V600L989 618L1053 606.5L1073.5 610L1092.5 606.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M165.5 235H156L142.202 286.744L141 378L155.5 357L334.5 363V370L442.5 375L453 372V365.5L709.5 375V382L722.5 380.5L796.5 383.5V377.5L911.5 383.5V304L843 297.5V300.5L828.5 304L759.5 297.5V289.5L524 268L523 271.5L513 276L411.5 265.5V257.5L302.5 246.5V250L295.5 257.5L165.5 243.5V235Z" fill="white" fill-opacity="0.19"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M334 139L160.5 114C154 142.5 141 199.8 141 201V285.5L155.5 234.5H165V242.5L295.5 256.5L302.5 249.5V246L410.5 256.5V264.5L512 276L524 270V267L759.5 288.5V297L827 303L843.5 299.5V297L911.5 303V225.5L796 208L782 213L708 202V194L452 157.5L443 164.5L334 147V139Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1093 458V385.5L1053 387L982 384V389L912.5 387V465.5H982V460L1053 458H1093Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1093 311.5L1052 316.5L982 309.5V311.5L967.5 314.5L912.5 309.5V387.5L982 389.5V384L1052 387.5L1093 386V311.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1094 238.5L1053 246.5L982 235.5L967.5 238.5L912.5 230.5V309L967.5 314L982 312V309L1053 317L1094 312V238.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1093.5 164.5L1053.5 176L980.5 160L966 164.5L912.5 152V231L966 238.5L982 235.5L1053.5 246.5L1093.5 238.5V164.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M1094.5 91L1052.5 105.5L912.5 69L811 115.5L912.5 137.5V152.5L967 163.5L978.5 160L1052.5 176L1093 165.5V131.5L1163 110L1094.5 91Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M196 0H158.5H144L140.5 106.5V201L160.5 113.5L334 139.5V147.5L442.5 165L452.5 156.5L707.5 193.5V202L781.5 213.5L796.5 207.5L911.5 226V147.5L196 0Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M795.5 549.5L911 540V600L989.5 619V652.5L886.5 668L821 645.5V630.5L591 659.5L608.5 669V700.5H142.5L140.5 581.5L155.5 596.5L334 585V592L341 596.5L452.5 585V574L709.5 556.5V562.5H722L795.5 556.5V549.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M912 540V460H842V468L773.5 469.5H759.5V463L524.5 468.5V476.5L420 480L412 477.5V471L302 473.5V481.5L173.5 486L166.5 480H155.5L141 475V581.5L155.5 597L241 591L333.5 585V591L341.5 596L453 585V573.5L710.5 556V562H723L797 556V548.5L912 540Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments='3k/2 квартиры, 4k/1 квартира'>
                                        <path d="M911.5 461V382.5L795 377.5V382.5L722 379.5L709 381V374L452.5 365V371L443 373.5L334 369.5V361.5L155 355.5L141 377.5V475L155 480H165.5L173 486.5L302 482.5V473.5L411 472V478L419.5 481L524 477.5V469L759 463.5V470.5L841.5 469V461H911.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                    <a class='b-s-presintation__point' href='#' data-point-apartments='true' data-entrance='3' data-storey='4' data-price='1455$' data-apartments>
                                        <path d="M1093 532.5V458L1052 457L982 459.5V465.5H912.5V543.5L924.5 546L982 542V532.5L1052 528L1093 532.5Z" fill="white" fill-opacity="0.19" stroke="white"></path>
                                    </a>
                                </svg>
                            </div>
                            <div class="b-animated-arrows b-s-presintation__arrows"><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-l-dust.svg"></span><span class="b-animated-arrows__sep"></span><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-r-dust.svg"></span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        <div class="im-popup im-popup_full" id="house_gallery" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup b-popup_no-pads b-popup_transparent"><a class="b-popup__close">&#10008;</a>
                    <section class="b-s-presintation mb-none">
                        <div class="b-s-presintatioz [jxe n__slider-wrap">
                            <div class="b-quantity b-s-presintation__quantity b-s-presintation__quantity_popup" data-quantity-presintation="true"><span class="b-quantity__current" data-current="true"></span><span class="b-quantity__total" data-total="true"></span>
                            </div>
                            <div class="b-nav-slider" data-presintation-nav="true">
                                <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup"><img class="b-btn__icon" src="../img/arr-l-dust.svg" alt="" role="presentation"/>
                                </button>
                                <button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup"><img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
                                </button>
                            </div>
                            <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000" data-touch-drag-no="true">
                                <div>
                                    <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="https://placehold.co/1440x584" alt="" role="presentation"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="https://placehold.co/1440x584" alt="" role="presentation"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="https://placehold.co/1440x584" alt="" role="presentation"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="https://placehold.co/1440x584" alt="" role="presentation"/>
                                    </div>
                                </div>
                                <div>
                                    <div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll"><img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="https://placehold.co/1440x584" alt="" role="presentation"/>
                                    </div>
                                </div>
                            </div>
                            <div class="b-animated-arrows b-s-presintation__arrows b-s-presintation__arrows_popup"><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-l-dust.svg"></span><span class="b-animated-arrows__sep"></span><span class="b-btn b-btn_round-md b-btn_transparent-beige"><img src="../img/arr-r-dust.svg"></span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        {{-- Local duplicate disabled: the shared layout provides the working invitation popup.
        <div class="im-popup" id="invitation" data-close-popup="true" data-static="true">
            <div class="im-popup-inside">
                <div class="b-popup"><a class="b-popup__close">&#10008;</a>
                    <div class="b-s-callback__title-wrap"><img class="b-s-callback__title-icon" src="../img/flower-big.svg"><span class="b-title-3 text-dark-green b-s-callback__title"><span class="text-l-green">Приглашаем посетить</span><br> Зеленую гавань</span>
                    </div>
                    <form class="b-form b-s-callback__form">
                        <p class="b-form__top-caption">Заполните форму и мы свяжемся с вами, чтобы предложить удобное время консультации в офисе продаж
                        </p>
                        <div class="b-form__grid">
                            <div class="b-form__grid-col"><input class="b-input" type="text" placeholder="Ваше имя"/>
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
                            <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" type="submit">Отправить заявку
                            </button>
                            <p class="b-form__caption">Нажимая на кнопку, вы принимаете<br> <a href='#'>условия обработки персональных данных</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        --}}

<script>
document.addEventListener('DOMContentLoaded', function() {
    var sortLinks = document.querySelectorAll('.b-dropdown_sort .b-dropdown__link[data-field]');
    var sortDropdownText = document.querySelector('.b-dropdown_sort [data-dropdown-input-text="true"]');
    var sortHiddenInput = document.querySelector('.b-dropdown_sort input[type="hidden"]');
    
    var sortTextMap = {
        'price_asc': 'Сначала дешевле',
        'price_desc': 'Сначала дороже',
        'square_value_asc': 'Сначала с меньшей площадью',
        'square_value_desc': 'Сначала с большей площадью'
    };
    
    sortLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var field = this.getAttribute('data-field');
            var sort = this.getAttribute('data-sort');
            var value = this.getAttribute('data-value');
            
            var key = field + '_' + sort;
            if (sortDropdownText) {
                sortDropdownText.textContent = sortTextMap[key] || 'Сортировать';
            }
            
            if (sortHiddenInput) {
                sortHiddenInput.value = value;
            }
            
            sortLinks.forEach(function(el) {
                el.classList.remove('is-active');
            });
            
            this.classList.add('is-active');
            
            var url = new URL(window.location.href);
            url.searchParams.set('sort_field', field);
            url.searchParams.set('sort_order', sort);
            url.searchParams.set('sort_value', value);
            url.searchParams.delete('page');
            
            window.location.href = url.toString();
        });
    });
                    
    var readyCheckbox = document.getElementById('ready-apartments');
    if (readyCheckbox) {
        readyCheckbox.addEventListener('change', function() {
            var url = new URL(window.location.href);
            if (this.checked) {
                url.searchParams.set('is_finished', '1');
            } else {
                url.searchParams.delete('is_finished');
            }
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });
    }
});

function getBYNSVG() {
    return '<svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/></svg>';
}

function initNewCards() {
    const globalCurrencyInput = document.querySelector('.b-property-filter input[name="currency"]');
    let currentCurrency = 'usd';
    
    if (globalCurrencyInput && globalCurrencyInput.value) {
        currentCurrency = globalCurrencyInput.value;
    } else {
        const urlParams = new URLSearchParams(window.location.search);
        const urlCurrency = urlParams.get("currency");
        if (urlCurrency === "usd" || urlCurrency === "byn" || urlCurrency === "rub") {
            currentCurrency = urlCurrency;
        }
    }
    
    document.querySelectorAll('.b-property-card__price').forEach(priceElement => {
        const dropdown = priceElement.closest('.b-property-card__head')?.querySelector('.b-dropdown');
        if (!dropdown) return;
        
        const dropdownText = dropdown.querySelector('[data-dropdown-input-text="true"]');
        if (!dropdownText) return;

        if (currentCurrency === 'byn') {
            const priceBYN = priceElement.getAttribute('data-price-byn');
            if (priceBYN) {
                priceElement.textContent = priceBYN;
            }
            dropdownText.innerHTML = getBYNSVG();
            const hiddenInput = dropdown.querySelector('input[type="hidden"]');
            if (hiddenInput) hiddenInput.value = '1';
        } else {
            const priceUSD = priceElement.getAttribute('data-price-usd');
            if (priceUSD) {
                priceElement.textContent = priceUSD;
            }
            dropdownText.innerHTML = '$';
            const hiddenInput = dropdown.querySelector('input[type="hidden"]');
            if (hiddenInput) hiddenInput.value = '0';
        }
    });
    
    if (typeof window.initFavAndCompareHandlers === 'function') {
        window.initFavAndCompareHandlers();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    let nextPageUrl = '{{ $showResults ? $apartments->nextPageUrl() : '' }}';
    let loading = false;
    let hasMorePages = !!nextPageUrl;
    let scrollThrottleTimeout;
    let loadedApartmentIds = new Set();
    let loadingTimeout = null;

    const loadingElement = document.getElementById('loading');
    
    if (loadingElement) {
        loadingElement.style.display = 'none';
    }

    function collectExistingIds() {
        document.querySelectorAll('[data-apartment-id]').forEach(el => {
            const id = el.getAttribute('data-apartment-id');
            if (id) loadedApartmentIds.add(id);
        });
    }
    collectExistingIds();

    function getPageNumber(url) {
        try {
            const u = new URL(url);
            const page = u.searchParams.get('page');
            return page ? parseInt(page, 10) : 1;
        } catch (e) {
            return 1;
        }
    }

    function setPageNumber(url, page) {
        const u = new URL(url);
        u.searchParams.set('page', page);
        return u.toString();
    }

    if (nextPageUrl) {
        const initialPage = getPageNumber(nextPageUrl);
        if (initialPage < 2) {
            nextPageUrl = setPageNumber(nextPageUrl, 2);
        }
    }

    function scheduleShowLoading() {
        if (!loadingElement) return;
        if (loadingTimeout) clearTimeout(loadingTimeout);
        loadingTimeout = setTimeout(() => {
            loadingElement.style.display = 'block';
        }, 250);
    }

    function cancelShowLoading() {
        if (loadingTimeout) {
            clearTimeout(loadingTimeout);
            loadingTimeout = null;
        }
        if (loadingElement) {
            loadingElement.style.display = 'none';
        }
    }

    async function loadMoreContent() {
        if (loading || !hasMorePages) return;

        loading = true;
        scheduleShowLoading();

        try {
            const url = new URL(nextPageUrl);
            const formElement = document.querySelector('.b-property-filter');

            if (formElement) {
                const formData = new FormData(formElement);
                new URLSearchParams(formData).forEach((value, key) => {
                    url.searchParams.append(key, value);
                });
            }

            const currentUrlParams = new URLSearchParams(window.location.search);
            const housTypeId = currentUrlParams.get('hous_type_id');
            if (housTypeId) {
                url.searchParams.set('hous_type_id', housTypeId);
            }

            url.searchParams.set('sort_field', currentUrlParams.get('sort_field') || 'id');
            url.searchParams.set('sort_order', currentUrlParams.get('sort_order') || 'desc');
            url.searchParams.set('booked', currentUrlParams.get('booked') || '0');

            const response = await fetch(url.toString(), {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.html && data.html.trim() !== '') {
                const parser = new DOMParser();
                const doc = parser.parseFromString(data.html, 'text/html');
                const newElements = doc.body.children;

                const listingsContainer = document.querySelector('.b-property-listings');
                let hasNewCards = false;

                Array.from(newElements).forEach(element => {
                    const apartmentId = element.querySelector('[data-apartment-id]')?.getAttribute('data-apartment-id');
                    
                    if (apartmentId && loadedApartmentIds.has(apartmentId)) {
                        return;
                    }
                    
                    if (apartmentId) {
                        loadedApartmentIds.add(apartmentId);
                    }
                    
                    listingsContainer.appendChild(element);
                    hasNewCards = true;
                });

                if (hasNewCards) {
                    initNewCards();
                }

                nextPageUrl = data.next_page_url;
                hasMorePages = !!nextPageUrl;

                if (!hasMorePages) {
                    window.removeEventListener('scroll', checkScroll);
                }
            }
        } catch (error) {
            console.error('Ошибка при загрузке:', error);
        } finally {
            loading = false;
            cancelShowLoading();

            if (typeof loadImageSwitcher === 'function') {
                loadImageSwitcher();
                updateCurrencyForNewCards();
            }
        }
    }

    function checkScroll() {
        if (scrollThrottleTimeout) {
            return;
        }

        scrollThrottleTimeout = setTimeout(() => {
            scrollThrottleTimeout = null;

            const listingsContainer = document.querySelector('.b-property-listings');
            if (!listingsContainer) return;

            const containerRect = listingsContainer.getBoundingClientRect();
            const containerBottom = containerRect.bottom;
            const viewportHeight = window.innerHeight;

            if (containerBottom <= viewportHeight + 300) {
                loadMoreContent();
            }
        }, 200);
    }

    function initScrollLoad() {
        if (!hasMorePages) return;
        
        const listingsContainer = document.querySelector('.b-property-listings');
        if (!listingsContainer) return;

        setTimeout(() => {
            window.addEventListener('scroll', checkScroll, { passive: true });
            
            const containerRect = listingsContainer.getBoundingClientRect();
            const containerBottom = containerRect.bottom;
            const viewportHeight = window.innerHeight;
            
            if (containerBottom < viewportHeight) {
                loadMoreContent();
            }
        }, 500);
    }

    initScrollLoad();
});

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const initialCurrency = urlParams.get('currency') || 'usd';

    function getBYNSVG() {
        return '<svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.9998 14.116C15.9998 10.8678 13.2161 8.23477 9.78203 8.23477H4.99671V2.22222H13.799V0H2.79725V12.9928H-0.00198364V15.2195H2.79725V20H4.99494L9.78247 19.9969C13.2143 19.9969 15.998 17.3638 15.998 14.116H15.9998ZM4.99804 12.9915V10.4539C6.59019 10.4539 8.20763 10.457 9.78336 10.457C12.0015 10.457 13.8008 12.0954 13.8008 14.116C13.8008 16.1366 12.0023 17.7751 9.78336 17.7764H4.99804V15.2182H9.99763V12.9915H4.99804Z" fill="#504D4F"/></svg>';
    }

    function initCurrencyDropdowns() {
        const dropdowns = document.querySelectorAll('.b-dropdown[data-dropdown="true"]:not([data-initialized])');

        dropdowns.forEach(dropdown => {
            const dropdownLinks = dropdown.querySelectorAll('[data-dropdown-link="true"]');
            const dropdownInputText = dropdown.querySelector('[data-dropdown-input-text="true"]');
            const cardContent = dropdown.closest('.b-property-card__content');

            if (!cardContent) return;

            const priceElement = cardContent.querySelector('.b-property-card__price');
            if (!priceElement) return;

            const priceUSD = priceElement.getAttribute('data-price-usd');
            const priceBYN = priceElement.getAttribute('data-price-byn');

            dropdownLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const value = this.getAttribute('data-value');

                    if (value === '0') {
                        priceElement.textContent = priceUSD;
                        dropdownInputText.innerHTML = '$';
                        dropdown.querySelector('input[type="hidden"]').value = '0';
                    } else if (value === '1') {
                        priceElement.textContent = priceBYN;
                        dropdownInputText.innerHTML = getBYNSVG();
                        dropdown.querySelector('input[type="hidden"]').value = '1';
                    }
                });
            });

            dropdown.setAttribute('data-initialized', 'true');
        });
    }

    function setInitialCurrency() {
        document.querySelectorAll('.b-property-card__price').forEach(priceElement => {
            const head = priceElement.closest('.b-property-card__head');
            if (!head) return;
            
            const dropdown = head.querySelector('.b-dropdown');
            if (!dropdown) return;
            
            const dropdownText = dropdown.querySelector('[data-dropdown-input-text="true"]');
            if (!dropdownText) return;

            if (initialCurrency === 'byn') {
                const priceBYN = priceElement.getAttribute('data-price-byn');
                if (priceBYN) {
                    priceElement.textContent = priceBYN;
                }
                dropdownText.innerHTML = getBYNSVG();
                const hiddenInput = dropdown.querySelector('input[type="hidden"]');
                if (hiddenInput) hiddenInput.value = '1';
            } else {
                const priceUSD = priceElement.getAttribute('data-price-usd');
                if (priceUSD) {
                    priceElement.textContent = priceUSD;
                }
                dropdownText.innerHTML = '$';
                const hiddenInput = dropdown.querySelector('input[type="hidden"]');
                if (hiddenInput) hiddenInput.value = '0';
            }
        });
    }

    setInitialCurrency();
    initCurrencyDropdowns();

    window.updateCurrencyForNewCards = function() {
        setInitialCurrency();
        initCurrencyDropdowns();
    };
});

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        if (typeof initNewCards === 'function') {
            initNewCards();
        }
    }, 100);
});
</script>
@endsection
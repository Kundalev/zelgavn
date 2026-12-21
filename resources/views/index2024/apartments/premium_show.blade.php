@extends('index2024.layouts.premium_layout', ['body_class' => 'p-apartments'])

@if(!empty($windowsView))
  @push('styles')
    <link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/windows-view.css') }}">
  @endpush
@endif

@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '12-01';
    $end = '01-31';
    $videoUrl = $apartment->houseType->file->url ?? '';
@endphp

@section('content')
    <div class="l-common-wrap">
      <section class="b-fs b-fs_rf">
        <video class="b-fs__video"
               @if($videoUrl) src="{{ $videoUrl }}" @endif
               autoplay="autoplay"
               muted="muted"
               playsinline="playsinline"
               loop="loop"
               type="video/mp4"
               preload="auto">
        </video>
        <header class="l-header b-fs__header">
			<div class="l-header__l">
				<div class="b-contacts-drop d-md-none" data-dropdown="true">
					<a class="b-btn-icon" data-dropdown-input="true">
						<img class="b-btn-icon__icon" src="/assets/index2024/img/phone.svg" >
					</a>
					@include('index2024.partials.callback_btn_dropdown', ['formName' => 'Форма заказать звонок (моб версия)'])
				</div>
				<a class="b-burger" href="#" data-modal-open="burger-menu">
					<span></span>
					<span></span>
					<span> </span>
				</a>
			</div>
			<div class="l-header__c">
				@if(request()->is('/'))
					<span class="b-logo">
						@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
							<img class="b-logo__icon-cap cap-main" src="/assets/index2024/img/snow-h.svg" alt="">
						@endif
						<img class="b-logo__icon d-max-sm-none" src="/assets/index2024/img/logo-white.svg" />
						<img class="b-logo__icon d-md-none" src="/assets/index2024/img/logo-white-second.svg" />
					</span>
				@else
					<a class="b-logo" href="/">
						@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
							<img class="b-logo__icon-cap cap-main" src="/assets/index2024/img/snow-h.svg" alt="">
						@endif
						<img class="b-logo__icon d-max-sm-none" src="/assets/index2024/img/logo-white.svg" />
						<img class="b-logo__icon d-md-none" src="/assets/index2024/img/logo-white-second.svg" />
					</a>
				@endif
				@include('index2024.menus.header')
			</div>
			<div class="l-header__r">
				<div class="b-contacts-drop" data-dropdown="true">
					<a class="b-btn-icon" data-dropdown-input="true">
						<img class="b-btn-icon__icon" src="/assets/index2024/img/phone-white.svg" />
					</a>
					@include('index2024.partials.callback_btn_dropdown', ['formName' => 'Заявка из меню сайта'])
				</div>
				<button class="b-btn b-btn_lg b-btn_beige snow-bg snow-top-third" type="button" data-dropdown-custom="choose-property" aria-expanded="true">Выбрать недвижимость</button>
			</div>
		</header>
        <div class="l-container-fix-c b-fs__container text-center">
          <div class="b-fs__content-wide">
            <div class="b-fs__wrap"><span class="b-title-2">{{ $apartment->title }}</span><span class="b-text">{!! optional($apartment->custom_attributes)->premium_content !!}</span>
            </div>
          </div>
        </div>
      </section>
      <div class="l-container bg-white">
        {{ Breadcrumbs::render('apartments.show', $apartment) }}
        <section class="b-quarter" id="quarter">
          <div class="b-quarter__grid">
            <div class="b-quarter__left">
              <div class="b-quarter__left-sticky" data-tabs="true">
                <div class="b-quarter__title-wrap-mobile"><span class="b-quarter__title">{{ $apartment->rooms }}-комнатная, {{ $apartment->square_value }} м²</span><span class="b-quarter__status">{{ $apartment->statusData()->title }}</span>
                </div>
                <div class="b-quarter__grid-wrap" style="position:relative">
                  <div class="b-quarter__scroll-x-wrap">
                    <div class="b-tabs-wrap"><a class="b-tab-button js-act" data-tab-link="unfurnished">Без мебели</a><span class="b-dots"></span><a class="b-tab-button" data-tab-link="with_furniture">С мебелью</a><span class="b-dots"></span><a class="b-tab-button" data-tab-link="bonus_floor">План этажа</a><span class="b-dots"></span><a class="b-tab-button" data-tab-link="on_map">На карте</a>@if(!empty($windowsView))<span class="b-dots"></span><a class="b-tab-button" data-tab-link="windows_plan">Вид из окон</a>@endif
                    </div>
                  </div>
                  <div class="b-quarter__content-wrap">
                    <div class="b-tab-content js-act" data-tab-content="unfurnished">
                      <div class="b-quarter-layout" data-sun-container="true"><img class="b-quarter-layout__img" src="{{ optional($apartment->image)->getUrl('index') }}" data-sun-image="true" alt="" role="presentation"/><img class="b-quarter-layout__animated-sun" src="{{ asset('assets/index2024/img/slider-sun.svg') }}" data-animated-sun="data-animated-sun" alt="" role="presentation"/>
                      </div>
                    </div>
                    <div class="b-tab-content" data-tab-content="with_furniture">
                      <div class="b-quarter-layout" data-sun-container="true"><img class="b-quarter-layout__img" src="{{ optional($apartment->compareImage)->getUrl('index') }}" data-sun-image="true" alt="" role="presentation"/><img class="b-quarter-layout__animated-sun" src="{{ asset('assets/index2024/img/slider-sun.svg') }}" data-animated-sun="data-animated-sun" alt="" role="presentation"/>
                      </div>
                    </div>
                    <div class="b-tab-content" data-tab-content="bonus_floor">
                      <div class="b-quarter-layout" data-sun-container="true"><img class="b-quarter-layout__img" src="{{ optional($floor->image)->getUrl('p_index') }}" data-sun-image="true" alt="" role="presentation"/><img class="b-quarter-layout__animated-sun" src="{{ asset('assets/index2024/img/slider-sun.svg') }}" data-animated-sun="data-animated-sun" alt="" role="presentation"/>
                      </div>
                    </div>
                    @if(!empty($windowsView))
                    <div class="b-tab-content" data-tab-content="windows_plan">
                      <div class="b-quarter-layout">
                        @include('index2024.apartments.partials.windows_view', ['windowsView' => $windowsView])
                      </div>
                    </div>
                    @endif
                    <div class="b-tab-content" data-tab-content="on_map">
                      <div class="b-quarter-layout" data-sun-container="true">
                        <div class="b-quarter-map" id="premium-map" data-map-lat="{{ $apartment->houseType->map_lat }}" data-map-lng="{{ $apartment->houseType->map_lng }}" data-img-path="/assets/map">

                        </div>
                      </div>
                    </div>
                    <div class="b-quarter__flex" data-js-hide-block-on-map="true">
                      <div class="b-sun-slider"><img class="b-sun-slider__icon" src="{{ asset('assets/index2024/img/sunrise.svg') }}" alt="" role="presentation"/>
                        <div class="b-sun-slider__slider-wrapper">
                          <div class="slider-frame-wrapper sun-slider"
                            data-slider-min="240"
                            data-slider-max="1260"
                            data-slider-start="240"
                            data-slider-step="1"
                            data-slider-type="time"
                            data-sun-slider="auto"
                            data-sun-slider-summer-start="48"
                            data-sun-slider-summer-end="309"
                            data-sun-slider-winter-start="130"
                            data-sun-slider-winter-end="230"
                            data-sun-slider-north-position="{{ $floor->azimut }}">
                            <div class="slider-frame slider-frame-custom">
                              <div class="slider-track-container">
                                <div class="slider-track" data-slider-element="true">
                                  <div class="slider-connect" style="background: #86807D;"></div>
                                </div>
                              </div>
                            </div>
                            <input class="slider-input-hidden" type="hidden" name="apartment_sun" value="390" data-slider-input="true">
                          </div>
                        </div><img class="b-sun-slider__icon" src="{{ asset('assets/index2024/img/sundown.svg') }}" alt="" role="presentation"/>
                      </div>
                      <label class="b-animated-checkbox" for="seasonToggle"><input type="checkbox" id="seasonToggle" onchange="this.parentElement.classList.toggle('active')"/><span class="b-animated-checkbox__label b-animated-checkbox__label_left">Лето</span><span class="b-animated-checkbox__track"><span class="b-animated-checkbox__thumb"><span class="b-animated-checkbox__icon-sun"> <img src="{{ asset('assets/index2024/img/summer.svg') }}" alt="" role="presentation"/></span><span class="b-animated-checkbox__icon-snow"><img src="{{ asset('assets/index2024/img/winter.svg') }}" alt="" role="presentation"/></span></span></span><span class="b-animated-checkbox__label b-animated-checkbox__label_right">Зима</span>
                      </label>
                    </div>
                    <div class="b-tab-content js-act" data-tab-content="unfurnished">
                      <div class="b-quarter__fullscreen"><a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-quarter__show-img" href="{{ optional($apartment->image)->getUrl('') }}" data-fancybox="unfurnished">
                        <svg class="icon icon-loupe ">
                          <use xlink:href="{{ asset('assets/index2024/img/sprite.svg#loupe') }}"></use>
                        </svg></a>
                      </div>
                    </div>
                    <div class="b-tab-content" data-tab-content="with_furniture">
                      <div class="b-quarter__fullscreen"><a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-quarter__show-img" href="{{ optional($apartment->compareImage)->getUrl('') }}" data-fancybox="with_furniture">
                        <svg class="icon icon-loupe ">
                          <use xlink:href="{{ asset('assets/index2024/img/sprite.svg#loupe') }}"></use>
                        </svg></a>
                      </div>
                    </div>
                    <div class="b-tab-content" data-tab-content="bonus_floor">
                      <div class="b-quarter__fullscreen"><a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-quarter__show-img" href="{{ optional($floor->image)->getUrl('') }}" data-fancybox="bonus_floor">
                        <svg class="icon icon-loupe ">
                          <use xlink:href="{{ asset('assets/index2024/img/sprite.svg#loupe') }}"></use>
                        </svg></a>
                      </div>
                    </div>

                    @if($apartment->compassImage)
                      <img class="b-quarter__compass" src="{{ optional($apartment->compassImage)->getUrl('compass') }}"> @elseif( $floor->compassImage)
                      <img class="b-quarter__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}">
                    @endif

                  </div>
                </div>
                <div style="padding:0 24px;">
                  <button class="b-custom-accordion" data-custom-accordion="data-custom-accordion" type="button" aria-expanded="false">
                    <div class="b-custom-accordion__head"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <g clip-path="url(#clip0_7801_205)">
                      <path d="M17.5 10C17.5 14.1421 14.1421 17.5 10 17.5C5.85786 17.5 2.5 14.1421 2.5 10C2.5 5.85786 5.85786 2.5 10 2.5C14.1421 2.5 17.5 5.85786 17.5 10Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#86807D" />
                      <path d="M8.07129 8.07139C8.16699 7.65892 8.40375 7.29282 8.74067 7.03634C9.07758 6.77986 9.4935 6.64911 9.91656 6.66667C10.3858 6.64068 10.8463 6.80132 11.1976 7.11355C11.5488 7.42579 11.7624 7.86427 11.7916 8.33333C11.7916 9.58659 9.9999 10 9.9999 10.8333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#86807D" />
                      <path d="M10.1043 13.125C10.1043 13.1456 10.0982 13.1657 10.0868 13.1829C10.0753 13.2 10.0591 13.2133 10.04 13.2212C10.021 13.2291 10 13.2312 9.97984 13.2272C9.95963 13.2231 9.94107 13.2132 9.92651 13.1987C9.91194 13.1841 9.90202 13.1655 9.898 13.1453C9.89398 13.1251 9.89604 13.1042 9.90392 13.0851C9.91181 13.0661 9.92516 13.0498 9.94229 13.0384C9.95942 13.0269 9.97956 13.0208 10.0002 13.0208" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#86807D" />
                      <path d="M10 13.0208C10.0276 13.0208 10.0541 13.0318 10.0737 13.0513C10.0932 13.0709 10.1042 13.0974 10.1042 13.125" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#86807D" />
                      </g>
                      <defs>
                      <clipPath id="clip0_7801_205">
                      <rect width="20" height="20" fill="white" />
                      </clipPath>
                      </defs>
                      </svg><span>Примечание к планировке</span>
                    </div>
                    <div class="b-custom-accordion__content" data-custom-accordion-content="data-custom-accordion-content">
                      <div class="b-custom-accordion__inner">
                        <p>Графические материалы сформированы на основании эскизов и могут уточняться в проектной документации.</p>
                        <p>Мебель, оборудование, бытовая техника, предметы интерьера, межкомнатные двери, а также направление открывания всех дверей изображены условно. Актуальная комплектация квартир приводится в договоре.</p>
                        <p>На планах приведены варианты зонирования помещения будущим собственником — указано потенциальное количество комнат, а штриховой линией — возможное размещение перегородок и элементов зашивки инженерных коммуникаций (не выполняются). Информация о количестве комнат в соответствии с проектной документацией указывается в договоре.</p>
                        <p>Площадь помещения указана согласно проекту, не учитывает отделку и строительные допуски, фактическая площадь может отличаться от указанной.</p>
                        <p>Представленная информация, включая характеристики помещений, не является публичной офертой. Актуальную информацию о наличии, параметрах, стоимости и условиях приобретения уточняйте в офисе продаж.</p>
                      </div>
                    </div>
                  </button>
                </div>
              </div>
            </div>
            <div class="b-quarter__right">
              <div class="b-quarter__grid-right" data-currency-widget="widget-2768">
                <div class="b-quarter__title-wrap"><span class="b-quarter__title">{{ $apartment->rooms }}-комнатная, {{ $apartment->square_value }} м²</span><span class="b-quarter__status">{{ $apartment->statusData()->title }}</span>
                </div>
                @if($apartment->show_price)
                <div class="b-switch-wrap" data-tabs="true">
                  <div class="b-switch-btn">
                    <button class="b-switch-btn__btn js-act" type="button" data-tab-link="byn"><span class="icon-byn">
                        <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M9.99973 8.4696C9.99973 6.52068 8.25991 4.94086 6.11362 4.94086H3.12279V1.33333H8.62423V0H1.74813V7.79568H-0.00138855V9.1317H1.74813V12H3.12169L6.11389 11.9981C8.25879 11.9981 9.9986 10.4183 9.9986 8.4696H9.99973ZM3.12363 7.7949V6.27234C4.11872 6.27234 5.12962 6.2742 6.11445 6.2742C7.50079 6.2742 8.62535 7.25724 8.62535 8.4696C8.62535 9.68196 7.50129 10.6651 6.11445 10.6658H3.12363V9.13092H6.24837V7.7949H3.12363Z" fill="#86807D"></path>
                        </svg></span><span>BYN</span>
                    </button>
                    <button class="b-switch-btn__btn" type="button" data-tab-link="usd"><span class="icon-dollar">$</span><span>USD</span>
                    </button>
                    <button class="b-switch-btn__btn" type="button" data-tab-link="rub"><span class="icon-rub">
                        <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M5.21175 0C6.16723 1.59509e-06 7.0837 0.39716 7.75948 1.10483C8.43521 1.81277 8.81558 2.77358 8.81566 3.77469C8.81558 4.77579 8.43513 5.73586 7.75948 6.44374C7.08371 7.15154 6.16741 7.55022 5.21175 7.55022H2.70803V8.62046H5.80193V10.1115H2.70803V12H1.28644V10.1115H0V8.62046H1.28644V7.55022H0V6.05927H1.28644V1.48929H0V0H5.21175ZM2.70803 6.05927H5.21175C5.49812 6.05927 5.78173 6.00033 6.04633 5.88556C6.31097 5.77072 6.55194 5.60279 6.75438 5.39078C6.9569 5.17859 7.11787 4.92613 7.22746 4.64901C7.33696 4.37195 7.39401 4.07458 7.39406 3.77469C7.39403 3.47487 7.33694 3.17746 7.22746 2.90038C7.11789 2.62329 6.95689 2.37081 6.75438 2.15862C6.5518 1.94644 6.31086 1.77779 6.04633 1.66301C5.78177 1.54827 5.49805 1.48929 5.21175 1.48929H2.70803V6.05927ZM8.60981 3.52772V3.52113C8.60768 3.49255 8.60605 3.46396 8.60351 3.43551C8.60629 3.46613 8.6076 3.49695 8.60981 3.52772Z" fill="#86807D"></path>
                        </svg></span><span>RUB</span>
                    </button>
                  </div>
                  <div class="b-tab-content js-act" data-tab-content="byn">
                    <div class="b-price-wrap">
                      <div class="b-price-wrap__content">
                        <div class="b-price-wrap__price-base"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_byn, 0,'.', ' ') }}</span>
                        </div>
                        <div class="b-price-wrap__price-meter"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_m_byn, 0, '.', ' ') }} за м²</span>
                        </div>
                      </div><span class="b-finish-label">Без отделки			</span>
                    </div>
                  </div>
                  <div class="b-tab-content" data-tab-content="usd">
                    <div class="b-price-wrap">
                      <div class="b-price-wrap__content">
                        <div class="b-price-wrap__price-base"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_usd, 0,'.', ' ') }}</span>
                        </div>
                        <div class="b-price-wrap__price-meter"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_m_usd, 0,'.', ' ') }} за м²</span>
                        </div>
                      </div><span class="b-finish-label">Без отделки			</span>
                    </div>
                  </div>
                  <div class="b-tab-content" data-tab-content="rub">
                    <div class="b-price-wrap">
                      <div class="b-price-wrap__content">
                        <div class="b-price-wrap__price-base">
                          <i class="currency-icon rub-icon">&#x20bd;</i>
                          <span>{{ number_format($apartment->price_rub, 0,'.', ' ') }}</span>
                        </div>
                        <div class="b-price-wrap__price-meter"><i class="currency-icon rub-icon">&#x20bd;</i><span>{{ number_format($apartment->price_m_rub, 0,'.', ' ') }} за м²</span>
                        </div>
                      </div><span class="b-finish-label">Без отделки			</span>
                    </div>
                  </div>
                </div>
                @endif
                <div class="b-terms-of-purchase" data-tabs="true"><span class="b-terms-of-purchase__title">Условия покупки</span>
                  <div class="b-terms-of-purchase__tabs-wrap">
                    <a class="b-tab-btn js-act" data-tab-link="installment">
                      <span class="b-tab-btn__title">Рассрочка от застройщика</span>
                      <span class="b-tab-btn__text">{{ $apartment->houseType->realityTypes->first()->installment_plan }}</span>
                    </a>
                    <a class="b-tab-btn" data-tab-link="credit">
                      <span class="b-tab-btn__title">Кредит</span>
                      <span class="b-tab-btn__text">{{ $apartment->houseType->realityTypes->first()->credit }}</span>
                    </a>
                    <a class="b-tab-btn" data-tab-link="full">
                      <span class="b-tab-btn__title">Полная оплата</span>
                      <span class="b-tab-btn__text">Ваши деньги без кредита и банка</span>
                    </a>
                  </div>
                  <div class="b-terms-of-purchase__container">
                    <div class="b-tab-content js-act" data-tab-content="installment">
                      <a class="b-btn b-btn_lg b-btn_full b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма рассрочка (премиум квартира)">Выбрать условия</a>
                    </div>
                    <div class="b-tab-content" data-tab-content="credit">
                      <a class="b-btn b-btn_lg b-btn_full b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма кредит (премиум квартира)">Рассчитать кредит</a>
                    </div>
                    <div class="b-tab-content" data-tab-content="full">
                      <a class="b-btn b-btn_lg b-btn_full b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма забронировать (премиум квартира)">Забронировать</a>
                    </div>
                  </div>
                </div>
                <div class="b-quarter__params" data-js-show="params" data-js-show-items="5">
                  <div class="b-quarter__params-item" data-js-show-item-id="1"><span class="b-quarter__params-name">Дом</span><span class="b-quarter__params-value">{{ $houseType->title }}</span>
                  </div>
                  <div class="b-quarter__params-item" data-js-show-item-id="2"><span class="b-quarter__params-name">Этаж</span><span class="b-quarter__params-value">{{ $floor->floor_number }} из {{ $apartment->houseType->floors->where('entrance_number', $apartment->floor->entrance_number)->last()->floor_number }}</span>
                  </div>
                  <div class="b-quarter__params-item" data-js-show-item-id="3"><span class="b-quarter__params-name">Номер квартиры</span><span class="b-quarter__params-value">{{ explode( ' ', $apartment->title )[1] }} </span>
                  </div>
                  <div class="b-quarter__params-item" data-js-show-item-id="4"><span class="b-quarter__params-name">Срок сдачи</span><span class="b-quarter__params-value">{{ $apartment->completion_term_label }}</span>
                  </div>
                  <div class="b-quarter__params-item" data-js-show-item-id="5"><span class="b-quarter__params-name">Отделка</span><a class="b-quarter__params-value is-link text-green">{{ $apartment->apartmentDecorations->first()->title }}</a>
                  </div>

                  @if(optional($apartment->custom_attributes)->stats->isNotEmpty())
                      @foreach($apartment->custom_attributes->stats as $stat)
                        @if($stat['title'] === "Высота потолков")
                        <div class="b-quarter__params-item" data-js-show-item-id="6">
                          <span class="b-quarter__params-name">Высота потолков, м</span>
                          <span class="b-quarter__params-value text-green">{{ $stat['value'] }}</span>
                        </div>
                        @endif
                      @endforeach
                    @endif

                    @if(!$apartment->apartmentTypes->isEmpty())
                    <div class="b-quarter__params-item" data-js-show-item-id="7">
                      <span class="b-quarter__params-name">Особенности</span>
                      @foreach($apartment->apartmentTypes as $apartmentType)
                        <span class="b-quarter__params-value text-green">{{ $apartmentType->title }}</span>
                      @endforeach
                    </div>
                    @endif

                  <button class="b-quarter__show-more-btn" data-js-show-button="params">Показать еще
                  </button>
                </div>
                <div class="b-quarter__pdf"><a class="b-btn b-btn_lg b-btn_full b-btn_beige" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}"> <span>Скачать PDF буклет</span>
                  <svg class="icon icon-download ">
                    <use xlink:href="img/sprite.svg#download"></use>
                  </svg></a>
                </div>
              </div><a class="b-hightlight-link" href="/{{ $apartment->houseType->map_link }}"><span class="b-hightlight-link__img-wrap"><img class="b-hightlight-link__img" src="{{ optional($apartment->houseType->screenGenplanImage)->getUrl('preview') }}" alt="" role="presentation"/></span><span class="b-hightlight-link__content"><span class="b-hightlight-link__text">Вся недвижимость на генплане</span><img class="b-hightlight-link__icon" src="{{ asset('assets/index2024/img/arr-r-dust.svg') }}" alt="" role="presentation"/></span></a>
            </div>
          </div>
        </section>
        <section class="b-custom-widget" data-js-fixed="true">
          <div class="b-custom-widget__left"><img class="b-custom-widget__img" src="{{ optional($apartment->image)->getUrl('compass') }}" alt="" role="presentation"/>
            <div class="b-custom-widget__info-wrap">
              <div class="b-custom-widget__title">{{ $apartment->rooms }}-комнатная
              </div>
              <div class="b-custom-widget__size">{{ $apartment->square_value }} м²
              </div>
            </div>
          </div>
          <div class="b-custom-widget__right-desk">
            @if($apartment->show_price)
            <div class="b-custom-widget__price-wrap" data-tabs="true">
              <div class="b-custom-widget__price-top">
                <div class="b-custom-widget__text">Стоимость квартиры*
                </div>
                <div class="b-custom-widget__switch">
                  <button class="b-custom-widget__switch-btn js-act" data-tab-link="btnByn"><i class="currency-icon nbrb-icon">BYN</i>
                  </button>
                  <button class="b-custom-widget__switch-btn" data-tab-link="btnUsd">$
                  </button>
                  <button class="b-custom-widget__switch-btn" data-tab-link="btnRub"><i class="currency-icon rub-icon">&#x20bd;</i>
                  </button>
                </div>
              </div>
              <div class="b-tab-content js-act" data-tab-content="btnByn">
                <div class="b-tab-content__price-wrap">
                  <div class="b-tab-content__price-full"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_byn, 0, '.', ' ') }}</span>
                  </div>
                  <div class="b-tab-content__price-meter"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_m_byn, 0, '.', ' ') }} за м²</span>
                  </div>
                </div>
              </div>
              <div class="b-tab-content" data-tab-content="btnUsd">
                <div class="b-tab-content__price-wrap">
                  <div class="b-tab-content__price-full"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_usd, 0, '.', ' ') }}</span>
                  </div>
                  <div class="b-tab-content__price-meter"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_m_usd, 0, '.', ' ') }} за м²</span>
                  </div>
                </div>
              </div>
              <div class="b-tab-content" data-tab-content="btnRub">
                <div class="b-tab-content__price-wrap">
                  <div class="b-tab-content__price-full"><i class="currency-icon rub-icon" style="font-family: nbrb, sans-serif;">&#x20bd;</i><span>{{ number_format($apartment->price_rub, 0, '.', ' ') }}</span>
                  </div>
                  <div class="b-tab-content__price-meter"><i class="currency-icon rub-icon" style="font-family: nbrb, sans-serif;">&#x20bd;</i><span>{{ number_format($apartment->price_m_rub, 0, '.', ' ') }} за м²</span>
                  </div>
                </div>
              </div>
            </div>
            @endif
            <a class="b-btn b-btn_lg b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма консультации (премиум квартира)">Записаться на консультацию</a>
          </div>
          @if($apartment->show_price)
          <div class="b-custom-widget__right-mob">
            <div class="b-custom-widget__right-mob__top"><span class="b-custom-widget__right-mob__text">Стоимость квартиры*</span>
            </div>
            <div class="b-custom-widget__right-mob__bottom" data-tabs="true">
              <div class="b-custom-widget__right-mob__left">
                <div class="b-tab-content js-act" data-tab-content="btnByn">
                  <div class="b-tab-content__price-wrap">
                    <div class="b-tab-content__price-full"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_byn, 0, '.', ' ') }}</span>
                    </div>
                    <div class="b-tab-content__price-meter"><i class="currency-icon nbrb-icon">BYN</i><span>{{ number_format($apartment->price_m_byn, 0, '.', ' ') }} за м²</span>
                    </div>
                  </div>
                </div>
                <div class="b-tab-content" data-tab-content="btnUsd">
                  <div class="b-tab-content__price-wrap">
                    <div class="b-tab-content__price-full"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_usd, 0, '.', ' ') }}</span>
                    </div>
                    <div class="b-tab-content__price-meter"><i class="currency-icon usd-icon">$</i><span>{{ number_format($apartment->price_m_usd, 0, '.', ' ') }} за м²</span>
                    </div>
                  </div>
                </div>
                <div class="b-tab-content" data-tab-content="btnRub">
                  <div class="b-tab-content__price-wrap">
                    <div class="b-tab-content__price-full"><i class="currency-icon rub-icon" style="font-family: nbrb, sans-serif;">&#x20bd;</i><span>{{ number_format($apartment->price_rub, 0, '.', ' ') }}</span>
                    </div>
                    <div class="b-tab-content__price-meter"><i class="currency-icon rub-icon" style="font-family: nbrb, sans-serif;">&#x20bd;</i><span>{{ number_format($apartment->price_m_rub, 0, '.', ' ') }} за м²</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="b-custom-widget__right-mob__right">
                <div class="b-dropdown" data-dropdown="true">
                  <input type="hidden" value="0" data-reset_value="0">
                  <div class="b-dropdown__input" data-dropdown-input="true"><span class="b-dropdown__input-text" data-dropdown-input-text="true"><svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_4017_15819)">
<path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D"></path>
</g>
<defs>
<clipPath id="clip0_4017_15819">
<rect width="10" height="12" fill="white"></rect>
</clipPath>
</defs>
</svg></span>
                  </div>
                  <div class="b-dropdown__container"><a class="b-dropdown__link" data-dropdown-link="true" data-tab-link="btnByn"><svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_4017_15819)">
<path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D"></path>
</g>
<defs>
<clipPath id="clip0_4017_15819">
<rect width="10" height="12" fill="white"></rect>
</clipPath>
</defs>
</svg></a><a class="b-dropdown__link" data-dropdown-link="true" data-tab-link="btnUsd">$</a><a class="b-dropdown__link" data-dropdown-link="true" data-tab-link="btnRub"><svg class="dropdown-icon__currency-byn" width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D"></path>
</svg></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif
          <div class="b-custom-widget__bottom-mob"><a class="b-btn b-btn_lg b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма консультации (премиум квартира)">Записаться на консультацию</a>
          </div>
        </section>
        @if($apartment->show_price)
        <p class="b-notation-text">* Цены указаны в USD ориентировочно. Расчет производится в белорусских рублях по курсу НБРБ.
        </p>
        @endif
      </div>
      <div class="b-bg-darkgreen">
        <section class="b-s-presintation mb-none cut-line-top-left">
          <div class="b-s-presintation__slider-wrap">
            <div class="b-quantity b-s-presintation__quantity" data-quantity-presintation="true"> <span class="b-quantity__current" data-current="true"> </span><span class="b-quantity__total" data-total="true"> </span>
            </div>
            <div class="b-nav-slider" data-presintation-nav="true">
              <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn"><img class="b-btn__icon" src="{{ asset('assets/index2024/img/arr-l-dust.svg') }}" alt="" role="presentation"/>
              </button>
              <button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn"><img class="b-btn__icon" src="{{ asset('assets/index2024/img/arr-r-dust.svg') }}" alt="" role="presentation"/>
              </button>
            </div>
            <div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000" data-slider-autoplay="false">
            @foreach ($houseType->sliderTopImages as $img)
              <div>
                <div class="b-s-presintation__img-wrap">
                  <img class="b-s-presintation__img b-s-presintation__img_center" src="{{ $img->getUrl('') }}" alt="" role="presentation"/>
                    <a class="b-s-presintation__mob-loupe im-popup-link" data-id="parking_gallery" data-to-slide="0">
                      <span class="b-btn b-btn_round-lg b-btn_transparent-beige">
                      <img src="{{ asset('assets/index2024/img/loupe.svg') }}"></span>
                    </a>
                </div>
              </div>
            @endforeach
            </div>
          </div>
        </section>
        <section class="b-premium-collection">
          <div class="l-container-fix">
            <div class="b-premium-collection__title-wrap"><span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="{{ asset('assets/index2024/img/flower.svg') }}" alt="" role="presentation"/><span>Инфраструктура</span></span>
              <div class="b-premium-collection__title">Продуманная инфраструктура
              </div>
              <p class="b-premium-collection__text">Мы продумываем инфраструктуру, чтобы она стала частью вашей повседневной жизни. Покупки, услуги, места для отдыха и встреч — всё это можно получить рядом с домом и интегрировать в собственный сценарий дня.
              </p>
            </div>
            <div class="b-collection-grid">
              <div class="b-collection-grid__col">
                @foreach($premium_advantages as $ad)
                <div class="b-radiobox b-radiobox_customs">
                  <input class="b-radiobox__input" type="radio" id="radio_{{ $ad->id }}" name="space" data-change-img="space_{{ $ad->id }}" @if($loop->index == 0) checked="checked" @endif/>
                  <label class="b-radiobox__label" for="radio_{{ $ad->id }}">{{ $ad->title }}
                  </label>
                  <div class="b-radiobox__content">
                    {!! $ad->description !!}
                  </div>
                </div>
                @endforeach
            </div>
            <div class="b-collection-grid__img-wrap">
                @foreach ($premium_advantages as $ad)
                <img class="b-collection-grid__img @if($loop->index == 0) js-act @endif" src="{{ $ad->image->getUrl('preview') }}" data-tab-img="space_{{ $ad->id }}" alt="" role="presentation"/>
                @endforeach
              </div>
          </div>
        </section>
        <section class="b-s-comfortable-territory b-s-comfortable-territory_premium overflow-h">
          <div class="b-s-comfortable-territory__top-content">
            <div class="l-container-fix">
              <span class="b-label-title b-label-title_light-green">
                <img class="b-label-title__icon" src="{{ asset('assets/index2024/img/flower.svg') }}" alt="" role="presentation"/>
                <span>Сценарии жизни</span>
              </span>
              <span class="b-title-2 b-title-2_content-md">{!! $apartment->houseType->realityTypes->first()->scenario_title !!}</span></span>
              <div class="b-s-comfortable-territory__text">
                <p>{{ $apartment->houseType->realityTypes->first()->scenario_description }}</p>
              </div>
              <div class="b-s-comfortable-territory__btn-row">
                <a class="b-btn b-btn_brand b-btn_lg im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Записаться на экскурсию (премиум квартира)">Записаться на экскурсию </a>
              </div>
            </div>
          </div>
          <div class="l-container-base">
            <div class="b-offer-carousel">
              <div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000" data-slider-autoplay="false">
                @foreach($apartment->houseType->realityTypes->first()->lifeScenarios as $scenario)
                <div>
                  <article class="b-card-offer b-card-offer_third b-custom-card" style="background-image: url({{ $scenario->mainImage?->getUrl() }});">
                    <a class="b-card-offer__layout-link"></a>
                    <div class="b-custom-card__inner-top"><span class="b-custom-card__label">{{ $scenario->title }}</span><span class="b-custom-card__title">{{ $scenario->description }}</span>
                    </div>
                    <div class="b-custom-card__inner-bottom">
                      {{-- <img class="b-custom-card__icon" src="{{ $scenario->iconImage->getUrl() }}" alt="" role="presentation"/> --}}
                    </div>
                  </article>
                </div>
                @endforeach

              </div>
            </div>
          </div>
        </section>
      </div>
      <section class="b-s-comfortable-territory b-s-comfortable-territory_custom overflow-h">
        <div class="b-s-comfortable-territory__top-content" style="background-image: url({{ optional($houseType->quarters()->first()->images->first())->getUrl() ?? '' }})">
          <div class="l-container-fix"><span class="b-label-title b-label-title_light-green"><img class="b-label-title__icon" src="{{ asset('assets/index2024/img/ico-flower-beige.svg') }}" alt="" role="presentation"/><span>{{ $houseType->quarters()->first()->title }}</span></span><span class="b-title-2 b-title-2_content-md">{{ $houseType->quarters()->first()->desc_title }}</span>
            <div class="b-s-comfortable-territory__text">
              {!! $houseType->quarters()->first()->desc_content !!}
            </div>
            @if($houseType->quarters()->first()->button_text && $houseType->quarters()->first()->button_href)
            <div class="b-s-comfortable-territory__btn-row">
              <a class="b-btn b-btn_beige b-btn_lg" href="{{ $houseType->quarters()->first()->button_href }}">{{ $houseType->quarters()->first()->button_text }}</a>
            </div>
            @endif
          </div>
        </div>
      </section>
      @if($apartment->apartmentDecorations->isNotEmpty())
        @if($apartment->apartmentDecorations->first()->parent)

        @php
          $html = $apartment->apartmentDecorations->first()->parent->content;
          preg_match('/src="([^"]+)"/', $html, $matches);
          $imageUrl = $matches[1] ?? null;
        @endphp

        <section class="b-premium-finishing bg-white">
          <div class="l-container-fix"><span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="{{ asset('assets/index2024/img/flower.svg') }}" alt="" role="presentation"/><span>Отделка</span></span>
            <div class="b-premium-finishing__title-wrap">
              <div class="b-premium-finishing__title">{{ $apartment->apartmentDecorations->first()->title }}
              </div>
              <p class="b-premium-finishing__text">{!! $html !!}
              </p>
          </div>
        </section>


        @else

        @if($apartment->apartmentDecorations->first()->id == 1)
        <section class="b-premium-finishing bg-white">
          <div class="l-container-fix"><span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="{{ asset('assets/index2024/img/flower.svg') }}" alt="" role="presentation"/><span>Отделка</span></span>
            <div class="b-premium-finishing__title-wrap">
              <div class="b-premium-finishing__title">Квартира без отделки
              </div>
              <p class="b-premium-finishing__text">Квартиры без отделки представляют собой помещения, которые позволяют владельцам самостоятельно реализовать свои дизайнерские идеи и выбрать отделку по вкусу.
              </p>
            </div>
          </div>
        </section>
        @else

          @php
            $html = $apartment->apartmentDecorations->first()->content;
            preg_match('/src="([^"]+)"/', $html, $matches);
            $imageUrl = $matches[1] ?? null;
          @endphp

        <section class="b-premium-finishing bg-white">
          <div class="l-container-fix"><span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="{{ asset('assets/index2024/img/flower.svg') }}" alt="" role="presentation"/><span>Отделка</span></span>
            <div class="b-premium-finishing__title-wrap">
              <div class="b-premium-finishing__title">Отделка {{ $apartment->apartmentDecorations->first()->title }}
              </div>
              <p class="b-premium-finishing__text"> {{ $apartment->apartmentDecorations->first()->content }}
              </p>
            </div><img class="b-premium-finishing__img" src="https://zelgavan.by{{ $imageUrl }}" alt="" role="presentation"/>
          </div>
        </section>
        @endif
        @endif
      @endif


      <div class="bg-stone">
        @if($sameApartments->isNotEmpty())
      <section class="b-s-housing-list">
        <div class="l-container-fix-r">
          <span class="b-title-big-2 b-title-big-2_content b-title-big-2_housing-title text-dust">Похожие <br>
          <span class="text-dark-gray">квартиры </span>
        </span>
          <div class="b-housing-list">
            @foreach($sameApartments as $apartment)
            <a class="b-house-item" href="{{ $apartment->href }}">
              <img class="b-house-item__img" src="{{ optional($apartment->image)->getUrl('slide') }}" alt="" role="presentation">
              <span class="b-house-item__content">
                <span class="b-house-item__labels-wrap">
                  <span class="b-realt-item b-realt-item_green">
                    <img class="b-realt-item__icon" src="{{ asset('assets/index2024/img/realt-item.jpg') }}" alt="" role="presentation">
                    <span>{{ $apartment->houseType->title }}</span>
                  </span>
                  <span class="b-about-label b-about-label_transparent">
                    <span class="b-about-label__title-wrap">{{ $apartment->floor->entrance_number }} подъезд</span>
                    <span class="b-about-label__title-wrap">{{ $apartment->floor->floor_number }} этаж</span>
                  </span>
                  @if($apartment->apartmentDecorations->isNotEmpty())
                  <span class="b-about-label b-about-label_transparent">
                    <span class="b-about-label__title-wrap">{{ $apartment->apartmentDecorations->first()->title }}</span>
                  </span>
                  @endif
                </span>
                <span class="b-house-item__title">{{ $apartment->formatted_rooms }} ({{ $apartment->formatted_area }})</span>
                <span class="b-house-item__labels-bottom">
                  <span class="b-label-title b-label-title_dark-gray b-label-title_sm b-house-item__label-title">{{ $apartment->statusData()->title }}</span>
                </span>
              </span>
              <span class="b-btn b-btn_lg b-btn_transparent b-house-item__btn">
                <span>Подробнее </span>
                <img class="b-btn__icon" src="{{ asset('assets/index2024/img/arr-r-dust.svg') }}">
              </span>
            </a>
            @endforeach
           </div>
          <a class="b-btn b-btn_lg b-btn_transparent" href="{{ $houseType->href }}"> <span>Смотреть все предложения</span><img class="b-btn__icon" src="{{ asset('assets/index2024/img/arr-r-dust.svg') }}">
          </a>
        </div>
      </section>
      @endif
      </div>
      @include('index2024.partials.bottom_house_type')
    </div>
@endsection

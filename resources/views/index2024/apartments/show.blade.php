@extends('index2024.layouts.layout', ['body_class' => 'p-housing-types p-apartment-'.$apartment->id])

@if(!empty($windowsView))
  @push('styles')
    <link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/windows-view.css') }}">
  @endpush
@endif
@if(!empty($windowOrientationView) && empty($windowsView))
  @push('styles')
    <link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/window-orientation-public-view.css') }}">
  @endpush
  @push('scripts')
    <script defer src="{{ timed_asset('/assets/index2024/js/window-orientation-public-view.js') }}"></script>
  @endpush
@endif

@section('content')
	<div class="l-container-fix-r">

		{{ Breadcrumbs::render('apartments.show', $apartment) }}

    <div class="b-product__grid">
        <div class="b-product__left" data-tabs="true">

          <div class="b-product__padding-wrap">

            <div class="b-tabs-wrap">
              <a class="b-tab-button js-act" data-tab-link="unfurnished">Без мебели</a>
              <span class="b-dots"></span>
              <a class="b-tab-button" data-tab-link="with_furniture">С мебелью</a>
              @if(!empty($windowsView))
                <span class="b-dots"></span>
                <a class="b-tab-button" data-tab-link="windows_plan">Вид из окон</a>
              @endif
              @if(!empty($windowOrientationView) && empty($windowsView))
                <span class="b-dots"></span>
                <a class="b-tab-button" data-tab-link="window_view">Вид из окон</a>
              @endif
              @if($apartment->cellarImage)
                <span class="b-dots"></span>
                <a class="b-tab-button" data-tab-link="bonus_floor">Бонус этаж</a>
              @endif
            </div>


            <div class="b-tab-content js-act" data-tab-content="unfurnished">
                <div class="b-product-layout"><img class="b-product-layout__img" src="{{ optional($apartment->image)->getUrl('') }}" alt="" role="presentation">
                    <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->image)->getUrl('') }}"
                    data-fancybox="unfurnished">
                        <svg class="icon icon-loupe ">
                            <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="b-tab-content" data-tab-content="with_furniture">
                <div class="b-product-layout"><img class="b-product-layout__img" src="{{ optional($apartment->compareImage)->getUrl('') }}" alt="" role="presentation">
                    <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->compareImage)->getUrl('') }}"
                    data-fancybox="with_furniture">
                        <svg class="icon icon-loupe ">
                            <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                        </svg>
                    </a>
                </div>
            </div>
            @if(!empty($windowsView))
            <div class="b-tab-content" data-tab-content="windows_plan">
                @include('index2024.apartments.partials.windows_view', ['windowsView' => $windowsView])
            </div>
            @endif
            @if(!empty($windowOrientationView) && empty($windowsView))
            <div class="b-tab-content" data-tab-content="window_view">
                <section class="b-window-view" data-window-orientation-public-view>
                    <div class="b-window-view__map" data-window-orientation-map role="region" aria-label="Вид из окон {{ $apartment->title }}"></div>
                    <div class="b-window-view__status" data-window-orientation-status>Загружаем карту…</div>
                    <script type="application/json" data-window-orientation-payload>{!! json_encode($windowOrientationView, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
                </section>
            </div>
            @endif
            @if($apartment->cellarImage)
            <div class="b-tab-content" data-tab-content="bonus_floor">
                <div class="b-product-layout"><img class="b-product-layout__img" src="{{ optional($apartment->cellarImage)->getUrl('') }}" alt="" role="presentation">
                    <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->cellarImage)->getUrl('') }}"
                    data-fancybox="bonus_floor">
                        <svg class="icon icon-loupe ">
                            <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                        </svg>
                    </a>
                </div>
            </div>
            @endif

            @if($apartment->compassImage)
            <img class="b-compass b-product__compass" src="{{ optional($apartment->compassImage)->getUrl('compass') }}"> @elseif( $floor->compassImage)
            <img class="b-compass b-product__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}"> @endif

          </div>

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
        <div class="b-product__right">
            <table class="b-product-table">
                <tbody>
                    <tr>
                        <td> <h1 class="b-title-table" style="color: #504d4f;">{{ $apartment->title }}</h1></td>
                        @if($apartment->statusData())
                        <td><span class="b-label-title b-label-title_dark-gray b-label-title_md b-product__table">{{ $apartment->statusData()->title }}</span></td>
                        @endif
                    </tr>
                    @if($apartment->square_value)
                    <tr>
                        <td>
                            <span>Площадь, м.кв.</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->square_value }}</span>
                        </td>
                    </tr>
                    @endif @if($apartment->rooms)


                    @if(optional($apartment->custom_attributes)->stats->isNotEmpty())
                      @foreach($apartment->custom_attributes->stats as $stat)
                        @if($stat['title'] === "Высота потолков")
                        <tr>
                          <td>
                              <span>Высота потолков, м</span>
                          </td>
                          <td>
                              <span class="b-title-4 text-dark-gray">{{ $stat['value'] }}</span>
                          </td>
                        </tr>
                        @endif
                      @endforeach
                    @endif




                    <tr>
                        <td>
                            <span>Комнаты</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->rooms }}</span>
                        </td>
                    </tr>
                    @endif @if($floor->floor_number)
                    <tr>
                        <td>
                            <span>Этаж</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $floor->floor_number }} из {{ $apartment->houseType->floors->where('entrance_number', $apartment->floor->entrance_number)->last()->floor_number }}</span>
                        </td>
                    </tr>
                    @endif @if($floor->entrance_number)
                    <tr>
                        <td>
                            <span>Подъезд</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $floor->entrance_number }}</span>
                        </td>
                    </tr>
                    @endif @if($houseType)
                    <tr>
                        <td>
                            <span>Дом</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $houseType->title }}</span>
                        </td>
                    </tr>
                    @endif @if(!empty($windowsView))
                    <tr>
                        <td>
                            <span>Окна</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $windowsView['sidesText'] }}</span>
                            <span class="b-windows-line__sun">{{ $windowsView['sunText'] }}</span>
                        </td>
                    </tr>
                    @endif @if(optional($apartment->custom_attributes)->pantry)
                    <tr>
                        <td>
                            <span>Кладовая</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ optional($apartment->custom_attributes)->pantry }} м²</span>
                        </td>
                    </tr>
                    @if($apartment->windowView)
                    <tr>
                        <td>
                            <span>Вид из окон</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->windowView->display_name }}</span>
                        </td>
                    </tr>
                    @endif
                    @endif @if($apartment->apartmentDecorations->isNotEmpty())
                    <tr>
                        <td>
                            <span>Отделка</span>
                        </td>
                        <td>
                            @foreach($apartment->apartmentDecorations as $apartmentDecoration)
                            <a class="b-btn b-title-4 text-l-green" href="#apartmentDecorations" data-anchor="true">
                                <sapn>{{ $apartmentDecoration->title }}</sapn>
                                <svg class="icon icon-arrow-down ">
                                    <use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
                                </svg>
                            </a>
                            @endforeach
                        </td>
                    </tr>
                    @endif @if($apartment->apartmentTypes->isNotEmpty())
                    <tr>
                        <td>
                            <span>Особенности</span>
                        </td>
                        <td>
                            @foreach($apartment->apartmentTypes as $apartmentType)
                            <a class="b-btn b-title-4 text-l-green" href="#apartmentTypes" data-anchor="true">
                                <sapn>{{ $apartmentType->title }}</sapn>
                                <svg class="icon icon-arrow-down ">
                                    <use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
                                </svg>
                            </a>
                            @endforeach
                        </td>
                    </tr>
                    @endif @if(optional($apartment->custom_attributes)->special_offer)
                    <tr>
                        <td>
                            <span>Акция</span>
                        </td>
                        <td>
                            {{ optional($apartment->custom_attributes)->special_offer }}
                        </td>
                    </tr>
                    @endif
                    @php
                        $isCityhouse = \App\Services\CityhouseDelivery::isCityhouse($houseType);
                        $finishingDeliveryLabel = $isCityhouse
                            ? \App\Services\CityhouseDelivery::finishingDeliveryLabel($apartment)
                            : null;
                    @endphp
                    @if($apartment->completion_term_label)
                    <tr>
                        <td>
                            <span>{{ $isCityhouse ? 'Сдача дома' : 'Срок сдачи' }}</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->completion_term_label }}</span>
                        </td>
                    </tr>
                    @endif
                    @if($finishingDeliveryLabel)
                    <tr>
                        <td><span>Сдача отделки</span></td>
                        <td><span class="b-title-4 text-dark-gray">{{ $finishingDeliveryLabel }}</span></td>
                    </tr>
                    @endif
                </tbody>
            </table>
            <div class="b-product__booklet">
                <a class="b-btn b-btn_lg b-btn_full b-btn_beige" href="{{ route('generate-pdf') }}?apartment_id={{ $apartment->id }}" style="margin-top:8px;" download>
                    <svg class="icon icon-download ">
                        <use xlink:href="/assets/index2024/img/sprite.svg?3#download"></use>
                    </svg>
                    <span>Скачать буклет</span>
                </a>
            </div>
        </div>
    </div>
</div>






	@if($apartment->show_price)
		<section class="b-s-product-widget" data-product-widget="ture" data-currency-widget="widget-{{ $apartment->id }}">
			<div class="b-s-product-widget__scroll">
				<div class="l-container-fix-r">
					<div class="b-product-widget">
						@if($apartment->priceMUsd > 0 || $apartment->priceMByn > 0)

              <div class="b-product-widget__btns" data-mobile-visible data-currency-control="all">
                <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd">
                  <span>$</span>
                </button>

                <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="rub">
                  <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D" />
                  </svg>
                </button>
              </div>

							<div class="b-product-widget__row">
								<div class="b-product-widget__row-l">
									<span class="b-title-5 b-product-widget__title">Метр квадратный*</span>
								</div>
								<div class="b-product-widget__row-r">
                  <div class="b-product-widget__selectable">


                    <p class="b-price text-beige b-product-widget__price"
                      data-currency-usd-value="{{ number_format($apartment->price_m_usd, 0, '.', ' ') }}"
                      data-currency-rub-value="{{ number_format($apartment->price_m_rub, 0, '.', ' ') }}"
                      data-currency-field-name="square-meter">
                      </p>
                    <div class="b-product-widget__btns" data-desktop-visible data-currency-control="square-meter">
                      <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd">
                        <span>$</span>
                      </button>

                      <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="rub">
                        <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D" />
                        </svg>
                      </button>
                    </div>
                  </div>
									<p class="b-price b-price_lg b-product-widget__price">
                    <svg class="b-product-widget__svg-currency" width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M9.70893 1.76508H3.65133V5.66781H6.82714C9.24906 5.66803 11.224 7.52652 11.224 9.83294V9.95075H11.2193C11.1532 12.202 9.20621 13.998 6.82714 13.9981L1.90253 14V10.7102H-0.0244141V8.94226H1.90253V0H9.70893V1.76508ZM3.65229 8.94131H7.09338V10.7093H3.65229V12.234H6.8281C8.30056 12.2328 9.47512 11.1482 9.47524 9.83294C9.47524 8.51757 8.30001 7.43217 6.8281 7.43193C6.28598 7.43193 5.73622 7.43151 5.1856 7.43097C4.67431 7.43047 4.16133 7.43009 3.65229 7.43002V8.94131Z" fill="#86807D" />
                    </svg>
                    {{ number_format($apartment->price_m_byn, 0, '.', ' ') }}
                  </p>
								</div>
							</div>
						@endif
						@if($apartment->priceUsd > 0 || $apartment->priceByn > 0)
							<div class="b-product-widget__row">
								<div class="b-product-widget__row-l">
									<span class="b-title-5 b-product-widget__title">Стоимость квартиры*</span>
								</div>
								<div class="b-product-widget__row-r">
                  <div class="b-product-widget__selectable">

                    <p class="b-price text-beige b-product-widget__price"
                      data-currency-usd-value="{{ number_format($apartment->price_usd, 0, '.', ' ') }}"
                      data-currency-rub-value="{{ number_format($apartment->price_rub, 0, '.', ' ') }}"
                      data-currency-field-name="apartment-cost">
                    </p>
                    <div class="b-product-widget__btns" data-desktop-visible data-currency-control="apartment-cost">
                      <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd">
                        <span>$</span>
                      </button>

                      <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="rub">
                        <svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M6.36992 0C7.53772 1.86094e-06 8.65785 0.463353 9.48381 1.28897C10.3097 2.1149 10.7746 3.23584 10.7747 4.40381C10.7746 5.57175 10.3096 6.69184 9.48381 7.5177C8.65787 8.34346 7.53794 8.80859 6.36992 8.80859H3.30982V10.0572H7.09125V11.7967H3.30982V14H1.57231V11.7967H0V10.0572H1.57231V8.80859H0V7.06915H1.57231V1.73751H0V0H6.36992ZM3.30982 7.06915H6.36992C6.71992 7.06915 7.06656 7.00039 7.38996 6.86649C7.71341 6.73251 8.00793 6.53659 8.25535 6.28924C8.50288 6.04169 8.69962 5.74715 8.83356 5.42385C8.9674 5.10061 9.03712 4.75368 9.03718 4.40381C9.03715 4.05402 8.96737 3.70704 8.83356 3.38378C8.69964 3.06051 8.50286 2.76595 8.25535 2.51839C8.00776 2.27085 7.71327 2.07409 7.38996 1.94018C7.06661 1.80632 6.71984 1.73751 6.36992 1.73751H3.30982V7.06915ZM10.5231 4.11567V4.10799C10.5205 4.07464 10.5185 4.04129 10.5154 4.0081C10.5188 4.04382 10.5204 4.07977 10.5231 4.11567Z" fill="#86807D" />
                        </svg>
                      </button>
                    </div>
                  </div>

									<p class="b-price b-price_lg b-product-widget__price">
                    <svg class="b-product-widget__svg-currency" width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M9.70893 1.76508H3.65133V5.66781H6.82714C9.24906 5.66803 11.224 7.52652 11.224 9.83294V9.95075H11.2193C11.1532 12.202 9.20621 13.998 6.82714 13.9981L1.90253 14V10.7102H-0.0244141V8.94226H1.90253V0H9.70893V1.76508ZM3.65229 8.94131H7.09338V10.7093H3.65229V12.234H6.8281C8.30056 12.2328 9.47512 11.1482 9.47524 9.83294C9.47524 8.51757 8.30001 7.43217 6.8281 7.43193C6.28598 7.43193 5.73622 7.43151 5.1856 7.43097C4.67431 7.43047 4.16133 7.43009 3.65229 7.43002V8.94131Z" fill="#86807D" />
                    </svg>
                    {{ number_format($apartment->price_byn, 0,'.', ' ') }}
                  </p>
								</div>
							</div>
						@endif
						<a class="b-btn b-btn_brand b-btn_lg b-product-widget__btn im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма консультации (квартира)">Записаться на консультацию</a>
					</div>
				</div>
			</div>
		</section>
	@endif
	@if($floor)
		<section class="b-section mb-64">
			<div class="l-container-fix-r">
				<table class="b-floor-plan">
					<tr>
						<td>
							<span class="text-beige">* Цены указаны в USD ориентировочно.<br/> Расчет производится в белорусских рублях по курсу НБРБ.</span>
						</td>
						<td>
							<div class="b-floor-plan__row">
								<img class="b-floor-plan__img" src="{{ optional($floor->image)->getUrl('plan') }}" alt="" role="presentation"/>
								<span class="b-title-5 b-floor-plan__title">План этажа</span>
								<a class="b-btn b-btn_lg b-btn_transparent" href="{{ $floor->href }}">
									<span>Смотреть</span>
									<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
								</a>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</section>
	@endif

    <section class="b-product-info cut-line-top mb-none overflow-h">
      <div class="l-container-fix-r">
        <div class="b-product-info__purchase-info">
          @foreach($purchaseTerms as $purchaseTerm)
            <a class="b-purchase-item" href="/{{ $purchaseTerm->slug }}">
              <div class="b-purchase-item__title-wrap">
                @if($purchaseTerm->preview)
                  <img class="b-purchase-item__img" src="{{ optional($purchaseTerm->preview)->getUrl('index') }}" alt="" role="presentation">
                @endif
                <span class="b-purchase-item__title">{{ $purchaseTerm->title }}</span>
              </div>
              <div class="b-purchase-item__text">{{ $purchaseTerm->custom_attributes->preview_content }}</div>
              <img class="b-purchase-item__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation">
            </a>
          @endforeach
        </div>

        <!--new blck calculator-->
        @if($apartment->show_price && $apartment->price > 0)
        <div class="p-credit-calculator">
          <div class="b-section-calculator" data-scroll-to="data-scroll-to">
            <div class="b-section-calculator__top-wrap">
              <div class="b-section-calculator__text-center"><span class="b-label-title b-label-title_beige b-label-title_custom"><img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation"/><span>Кредитный калькулятор </span></span>
              </div>
              <div class="b-top-group">
			  <span class="b-title-big-2 b-title-big-2_inner-item text-dust">Кредитный  <br><span class="text-dark-gray">калькулятор</span></span>
              </div>
              <div class="b-grid-list__block-title">Параметры кредита
                </div>

            </div>
            <div class="b-grid-list">
              <div class="b-grid-list__left">
			  <p class="b-grid-list__subtext">Стоимость в USD и RUB указана справочно. Все расчеты производятся в BYN по курсу НБРБ.
                </p>
                <div class="b-switch-btn b-switch-btn_stone" data-currency-switch="data-currency-switch">
                  <button class="b-switch-btn__btn is-active" data-currency-type="byn"><span class="icon-byn">
                      <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.99973 8.4696C9.99973 6.52068 8.25991 4.94086 6.11362 4.94086H3.12279V1.33333H8.62423V0H1.74813V7.79568H-0.00138855V9.1317H1.74813V12H3.12169L6.11389 11.9981C8.25879 11.9981 9.9986 10.4183 9.9986 8.4696H9.99973ZM3.12363 7.7949V6.27234C4.11872 6.27234 5.12962 6.2742 6.11445 6.2742C7.50079 6.2742 8.62535 7.25724 8.62535 8.4696C8.62535 9.68196 7.50129 10.6651 6.11445 10.6658H3.12363V9.13092H6.24837V7.7949H3.12363Z" fill="#86807D"></path>
                      </svg></span><span>BYN</span>
                  </button>
                  <button class="b-switch-btn__btn" data-currency-type="usd"><span class="icon-dollar">$</span><span>USD</span>
                  </button>
                  <button class="b-switch-btn__btn" data-currency-type="rub"><span class="icon-rub">
                      <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.21175 0C6.16723 1.59509e-06 7.0837 0.39716 7.75948 1.10483C8.43521 1.81277 8.81558 2.77358 8.81566 3.77469C8.81558 4.77579 8.43513 5.73586 7.75948 6.44374C7.08371 7.15154 6.16741 7.55022 5.21175 7.55022H2.70803V8.62046H5.80193V10.1115H2.70803V12H1.28644V10.1115H0V8.62046H1.28644V7.55022H0V6.05927H1.28644V1.48929H0V0H5.21175ZM2.70803 6.05927H5.21175C5.49812 6.05927 5.78173 6.00033 6.04633 5.88556C6.31097 5.77072 6.55194 5.60279 6.75438 5.39078C6.9569 5.17859 7.11787 4.92613 7.22746 4.64901C7.33696 4.37195 7.39401 4.07458 7.39406 3.77469C7.39403 3.47487 7.33694 3.17746 7.22746 2.90038C7.11789 2.62329 6.95689 2.37081 6.75438 2.15862C6.5518 1.94644 6.31086 1.77779 6.04633 1.66301C5.78177 1.54827 5.49805 1.48929 5.21175 1.48929H2.70803V6.05927ZM8.60981 3.52772V3.52113C8.60768 3.49255 8.60605 3.46396 8.60351 3.43551C8.60629 3.46613 8.6076 3.49695 8.60981 3.52772Z" fill="#86807D"></path>
                      </svg></span><span>RUB</span>
                  </button>
                </div>
                <div class="b-grid-list__calc-item">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Стоимость квартиры</label>
                    <div class="slider-frame-wrapper" data-slider-min="1" data-slider-max="100000000" data-slider-start="{{ number_format($apartment->price_byn, 0,'.', '') }}" data-slider-step="1" data-slider-format="true" data-slider-type="price">
                      <div class="slider-frame slider-frame-custom" data-slider-disabled>
                        <div class="slider-header">
                          <div class="slider-value-editable" contenteditable="false" data-slider-value="true">{{ number_format($apartment->price_byn, 0,'.', '') }}</div><span class="slider-suffix">BYN</span>
                        </div>
                        <div class="slider-track-container">
                          <div class="slider-track" data-slider-element="true"></div>
                        </div>
                      </div>
                      <input class="slider-input-hidden" type="hidden" name="apartment_price" value="{{ number_format($apartment->price_byn, 0,'.', '') }}" data-slider-input="true">
                    </div>
                  </div>
                </div>
                <div class="b-grid-list__calc-item">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Срок ипотеки</label>
                    <div class="slider-frame-wrapper" data-slider-min="1" data-slider-max="30" data-slider-start="20" data-slider-step="1" data-slider-format="false" data-slider-type="years">
                      <div class="slider-frame">
                        <div class="slider-header slider-header-custom">
                          <div class="slider-value-editable" contenteditable="true" data-slider-value="true">13</div><span class="slider-suffix">лет</span>
                        </div>
                        <div class="slider-track-container">
                          <div class="slider-track" data-slider-element="true"></div>
                        </div>
                      </div>
                      <input class="slider-input-hidden" type="hidden" name="mortgage_term" value="13" data-slider-input="true">
                    </div>
                  </div>
                </div>
                <div class="b-grid-list__calc-item" style="margin-bottom: 32px">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Первоначальный взнос</label>
                    <div class="slider-frame-wrapper" data-slider-min="0" data-slider-max="900000" data-slider-start="25000" data-slider-step="1" data-slider-format="true" data-slider-type="deposit">
                      <div class="slider-frame">
                        <div class="slider-header slider-header-custom">
                          <div class="slider-value-editable" contenteditable="true" data-slider-value="true">625 000</div><span class="slider-suffix">BYN | <span class="slider-percent" data-percent-value="true">15%</span></span>
                        </div>
                        <div class="slider-track-container">
                          <div class="slider-track" data-slider-element="true"></div>
                        </div>
                      </div>
                      <input class="slider-input-hidden" type="hidden" name="initial_deposit" value="625000" data-slider-input="true">
                    </div>
                    <div class="slider-buttons">
                      <button class="slider-button" type="button" data-percent="20">20%</button>
                      <button class="slider-button" type="button" data-percent="30">30%</button>
                      <button class="slider-button" type="button" data-percent="40">40%</button>
                      <button class="slider-button" type="button" data-percent="50">50%</button>
                    </div>
                  </div>
                </div><a class="b-btn b-btn_lg b-btn_full b-btn_custom-1 b-btn-h-mob" href="#" data-calculate-payment="data-calculate-payment">Рассчитать платеж</a>
                <a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-btn-h-mob im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма Записаться на консультацию (кредит на квартиру)">Записаться на консультацию</a>
                <div class="b-bottom-line"><a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-next-slide b-btn-h-desk" href="#">Выбрать банк<img class="b-btn__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation"></a>
                </div>
                <p class="b-grid-list__text-note b-grid-list__text-note_hidden">Стоимость в USD указана справочно. Все расчеты производятся в BYN по курсу НБРБ.
                </p>
              </div>

              <div class="b-grid-list__right"><a class="b-btn-back b-btn-h-desk" data-back-step="data-back-step"><img class="b-btn-back__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/><span class="b-btn-back__text">Назад</span></a>
                <div class="b-grid-list__block-title">Банк кредитования
                </div>
                <div class="b-grid-list__terms-list" data-show-more="4">
                  @foreach($credits as $credit)
                  <div class="b-radiobox b-terms-item-radio">
                    <input
                    class="b-radiobox__input"
                    type="radio"
                    id="{{ $credit->id }}"
                    name="radio"
                    data-p1_percent="{{ $credit->p1_percent }}"
                    data-p1_duration="{{ $credit->p1_duration }}"
                    data-delay="{{ (int) ($credit->delay ?? 0) }}"
                    data-p2_percent="{{ $credit->p2_percent }}"
                    data-duration="{{ $credit->duration / 12 }}"
                    data-payment_type="{{ $credit->is_annuity ? 'annuit' : ($credit->is_differentiated ? 'diff' : '') }}"
                    data-deposit="{{ $credit->deposit }}" {{ request()->get('credit', 0) == $credit->id ? 'checked' : '' }}
                    />
                    <label class="b-radiobox__label" for="{{ $credit->id }}" style="background: #F5F5F5;">
                      <span class="b-terms-item">
                        <img class="b-terms-item__title" src="{{ $credit->bank->getMainImage()->getUrl('main') }}" alt="" role="presentation"/>
                        <span class="b-terms-item__info">
                          <span class="b-terms-item__info-text-wrap">
                            <p class="b-terms-item__label">Ставка
                            </p>
                            @if(!isset($credit->p2_percent))
                              <p class="b-terms-item__text">{{ $credit->p1_percent }}% - на весь срок кредитования
                            @else
                            <p class="b-terms-item__text">{{ $credit->p1_percent }}% - первые {{ $credit->p1_duration }} месяцев <br> {{ $credit->p2_percent }}% - остальной срок
                            @endif
                            </p></span><span class="b-terms-item__info-text-wrap">
                            <p class="b-terms-item__label">Срок кредита
                            </p>

                            <p class="b-terms-item__text">{{ $credit->duration }} месяцев ({{ $credit->duration / 12 }} лет)
                            </p></span>
                            <span class="b-terms-item__info-text-wrap">
                              <p class="b-terms-item__label">Первоначальный взнос</p>
                              <p class="b-terms-item__text">{{ $credit->deposit }}%</p>
                            </span>
                            @if(isset($credit->delay))
                            <span class="b-terms-item__info-text-wrap">
                              <p class="b-terms-item__label">Отсрочка платежа</p>
                              <p class="b-terms-item__text">
                                @if($credit->delay != 0)
                                {{ $credit->delay }} месяцев
                                @else
                                нет
                                @endif
                              </p>
                            </span>
                            @endif
                        </span>
                      </span>
                    </label>
                  </div>
                  @endforeach
                  <button class="show-more-btn" data-show-more-button>
                    <span>Смотреть все банки</span>
                    <img class="show-more-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation">
                  </button>
                </div>
                <a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-next-slide b-btn-h-desk" href="#">
                  Рассчитать платеж
                  <img class="b-btn__btn__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation"/>
                </a>
              </div>
            </div>
            <div class="b-payments-date"><a class="b-btn-back b-btn-h-desk" data-back-step="data-back-step"><img class="b-btn-back__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/><span class="b-btn-back__text">Назад    </span></a>
              <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">График <span class="text-dark-gray">платежей</span></span>
              </div>
              <div class="b-table-scroll">
                <table class="payment-table">
                  <thead>
                    <tr>
                      <th>Месяц выплаты</th>
                      <th>Остаток кредита на начало периода, BYN</th>
                      <th>Платеж по кредиту, BYN</th>
                      <th>Остаток кредита на конец периода, BYN</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        @endif
        <!--new blck calculator END-->

        @if($apartment->apartmentTypes->isNotEmpty())
          <div class="b-product-info__equipment">
            <span class="b-title-big-2 b-title-big-2_content text-dust">В этой <span class="text-dark-gray">квартире</span></span>
          </div>
        @endif
      </div>

      @if($apartment->apartmentTypes->isNotEmpty())
        <div id="apartmentTypes" class="b-equipment-carousel">
          <div class="l-container-base">
            <div class="b-equipment-items">
              <div class="b-equipment-items__carousel" data-purchases-carousel="true" data-play="true" data-timeout="3000">

                  @foreach($apartment->apartmentTypes as $apartmentType)
                    @if($apartmentType->is_show_block)
                      <div>
                        <a class="b-equipment-item" href="/apartment-types/{{ $apartmentType->slug }}">
                          <img class="b-equipment-item__slide-img" src="{{ optional($apartmentType->previewImage)->getUrl('preview') }}" alt="" role="presentation">

                            <span class="b-equipment-item__text-wrap">
                              <span class="b-equipment-item__label-wrap">
                                <img class="b-equipment-item__img" src="/assets/index2024/img/gallery-purchase-1.svg" alt="" role="presentation">
                                <span class="b-equipment-item__label">{{ $apartmentType->title }}</span>
                              </span>
                              <img class="b-equipment-item__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation">
                            </span>

                        </a>
                      </div>

                    @else
                    <div>
                      <a class="b-equipment-item">
                          <img class="b-equipment-item__slide-img" src="{{ optional($apartmentType->previewImage)->getUrl('preview') }}" alt="" role="presentation">

                            <span class="b-equipment-item__text-wrap">
                              <span class="b-equipment-item__label-wrap">
                                <img class="b-equipment-item__img" src="/assets/index2024/img/gallery-purchase-1.svg" alt="" role="presentation">
                                <span class="b-equipment-item__label">{{ $apartmentType->title }}</span>
                              </span>
                            </span>

                      </a>
                    </div>
                    @endif
                  @endforeach


              </div>
            </div>
          </div>
        </div>
      @endif

      <div class="l-container-fix">
        <div class="b-personal-selection">
          <div class="b-personal-selection__left b-personal-selection__left_darker">
            <p>Знакомство с кварталом, посещение готовых квартир, развитие инфраструктуры</p>
          </div>
          <a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма Записаться на экскурсию (квартира)">Записаться на экскурсию</a>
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

        <section class="b-s-presintation b-house-page cut-line-top" id="apartmentDecorations">
          <div class="b-s-presintation__img-wrap"> <img class="b-s-presintation__img" src="https://zelgavan.by{{ $imageUrl }}" alt="" role="presentation">
            <div class="l-container-fix">
              <div class="b-s-presintation__hightlight-wrap">
                <span class="b-s-presintation__title">Отделка <br class="b-new-line_mobile"> {{ $apartment->apartmentDecorations->first()->title }}</span>
                <a class="b-s-presintation__link" href="{{ route('index.finishings.show', ['slug' =>'otdelka-' .  Str::slug($apartment->apartmentDecorations->first()->parent->title)]) }}"><span>Подробнее </span>
                <img src="/assets/index2024/img/arr-r.svg"></a>
              </div>
            </div>
          </div>
        </section>
        @else

        @if($apartment->apartmentDecorations->first()->id == 1)
        <div class="l-container-fix-r">
          <section class="b-s-house-info" style="margin-top: 40px; margin-bottom: 40px">
					<span class="b-label-title b-label-title_beige" id="apartmentDecorations">
					<img class="b-label-title__icon" src="/assets/index2024/img/flower.svg" alt="" role="presentation">
					<span>Отделка </span></span>
					<div class="b-s-house-info__slide">
						<span class="b-title-big-3 text-dark-gray mb-32">Без отделки</span>
						<p>Квартиры без отделки представляют собой помещения, которые позволяют владельцам самостоятельно реализовать свои дизайнерские идеи и выбрать отделку по вкусу. </p>
					</div>
				</section>
        </div>
        @else

        @php
          $html = $apartment->apartmentDecorations->first()->content;
          preg_match('/src="([^"]+)"/', $html, $matches);
          $imageUrl = $matches[1] ?? null;
        @endphp

        <section class="b-s-presintation b-house-page cut-line-top" id="apartmentDecorations">
          <div class="b-s-presintation__img-wrap"> <img class="b-s-presintation__img" src="https://zelgavan.by{{ $imageUrl }}" alt="" role="presentation">
            <div class="l-container-fix">
              <div class="b-s-presintation__hightlight-wrap">
                <span class="b-s-presintation__title">Отделка <br class="b-new-line_mobile"> {{ $apartment->apartmentDecorations->first()->title }}</span>
                <a class="b-s-presintation__link" href="{{ route('index.finishings.show', ['slug' =>'otdelka-' . Str::slug($apartment->apartmentDecorations->first()->title)]) }}"><span>Подробнее </span>
                <img src="/assets/index2024/img/arr-r.svg"></a>
              </div>
            </div>
          </div>
        </section>
        @endif
        @endif
      @endif


        @if($apartment->apartmentExtras->isNotEmpty())
        <section class="b-s-additionally mb-none">
        <div class="l-container-fix-r"><span class="b-title-big-2 b-title-big-2_content-md text-dust-beige"><span>Полный комплект <br> </span><span class="text-dust">для комфортной <br> жизни</span></span>
          <div class="b-stock__grid b-s-additionally__grid">
            @foreach($apartment->apartmentExtras as $extra)
            <article class="b-card-offer b-card-offer_second">
              <div class="b-card-offer__bg" style="background-image: url({{ optional($extra->mainImage)->getUrl('card') }});">
              </div><span class="b-card-offer__status">не входит в стоимость квартиры</span><a class="b-card-offer__layout-link" @if($extra->id === 3) href="/realty-type/parkings-lots" @endif></a>
              <div class="b-card-offer__content">
                <div class="b-card-offer__bottom"><span class="b-title-2 b-card-offer__title b-card-offer__title b-card-offer__title_lg">{{ $extra->title }}</span>
                  <div class="b-card-offer__text">
                    @if($extra->short_content)
						<p>{{ $extra->short_content }}</p>
					@endif
                    <span class="b-card-offer__label">
                    <svg class="icon icon-warning ">
                      <use xlink:href="img/sprite.svg#warning"></use>
                    </svg>
                    <span>Обязательная покупка при приобретении квартиры</span>
                    @if($extra->id === 3)
                        <div class="b-conditions-card__btn">
                            <img class="btn-icon loaded tns-complete"
                                src="{{ asset('assets/index2024/img/arr-r-dust.svg') }}"
                                style="filter: brightness(0) invert(1);">
                        </div>
                    @endif
                    </span>
                  </div>
                </div>
              </div>
            </article>
            @endforeach
          </div>
        </div>
      </section>
      @endif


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

	@include('index2024.partials.bottom_house_type')
@endsection

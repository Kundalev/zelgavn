{{-- resources/views/index2024/partials/apartment-card.blade.php --}}
@php
    $floor = $apartment->floor;
    $houseType = $apartment->houseType;
@endphp
<div class="b-complete-rooms__tab-container-wrap">
  <div class="b-product">
    <div class="l-container-fix-r">
      <div class="b-product__grid"> 
        <div class="b-product__left" data-tabs="true">
          <div class="b-tabs-wrap">
            <a class="b-tab-button js-act" data-tab-link="unfurnished">Без мебели</a>
            <span class="b-dots"></span>
            <a class="b-tab-button" data-tab-link="with_furniture">С мебелью</a>
            @if($apartment->cellarImage)
              <span class="b-dots"></span>
              <a class="b-tab-button" data-tab-link="bonus_floor">Бонус этаж</a>
            @endif
          </div>
          
          <div class="b-tab-content js-act" data-tab-content="unfurnished">
            <div class="b-product-layout">
              <img class="b-product-layout__img" src="{{ optional($apartment->image)->getUrl('') }}" alt="" role="presentation"/>
              <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->image)->getUrl('') }}" data-fancybox="unfurnished">
                <svg class="icon icon-loupe ">
                  <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                </svg>
              </a>
            </div>
          </div>
          
          <div class="b-tab-content" data-tab-content="with_furniture">
            <div class="b-product-layout">
              <img class="b-product-layout__img" src="{{ optional($apartment->compareImage)->getUrl('') }}" alt="" role="presentation"/>
              <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->compareImage)->getUrl('') }}" data-fancybox="with_furniture">
                <svg class="icon icon-loupe ">
                  <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                </svg>
              </a>
            </div>
          </div>
          
          @if($apartment->cellarImage)
          <div class="b-tab-content" data-tab-content="bonus_floor">
            <div class="b-product-layout">
              <img class="b-product-layout__img" src="{{ optional($apartment->cellarImage)->getUrl('') }}" alt="" role="presentation"/>
              <a class="b-btn-circle b-btn-circle_hidden_md b-btn-circle_l-beige b-product__show-img" href="{{ optional($apartment->cellarImage)->getUrl('') }}" data-fancybox="bonus_floor">
                <svg class="icon icon-loupe ">
                  <use xlink:href="/assets/index2024/img/sprite.svg?#loupe"></use>
                </svg>
              </a>
            </div>
          </div>
          @endif
          
          @if($apartment->compassImage)
            <img class="b-compass b-product__compass" src="{{ optional($apartment->compassImage)->getUrl('compass') }}">
          @elseif($floor->compassImage)
            <img class="b-compass b-product__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}">
          @endif
        </div>
        
        <div class="b-product__right">
          <table class="b-product-table">
            <tr> 
              <td><span class="b-title-table">{{ $apartment->title }}</span></td>
              @if($apartment->statusData())
              <td><span class="b-label-title b-label-title_dark-gray b-label-title_md b-product__table">{{ $apartment->statusData()->title }}</span></td>
              @endif
            </tr>
            @if($apartment->square_value)
            <tr> 
              <td><span>Площадь, м.кв.</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $apartment->square_value }}</span></td>
            </tr>
            @endif
            @if(optional($apartment->custom_attributes)->stats->isNotEmpty())
              @foreach($apartment->custom_attributes->stats as $stat)
                @if($stat['title'] === "Высота потолков")
                <tr>
                  <td><span>Высота потолков, м</span></td>
                  <td><span class="b-title-4 text-dark-gray">{{ $stat['value'] }}</span></td>
                </tr>
                @endif
              @endforeach
            @endif
            @if($apartment->rooms)
            <tr> 
              <td><span>Комнаты</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $apartment->rooms }}</span></td>
            </tr>
            @endif
            @if($floor->floor_number)
            <tr> 
              <td><span>Этаж</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $floor->floor_number }} из {{ $apartment->houseType->floors->where('entrance_number', $apartment->floor->entrance_number)->last()->floor_number }}</span></td>
            </tr>
            @endif
            @if($floor->entrance_number)
            <tr> 
              <td><span>Подъезд</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $floor->entrance_number }}</span></td>
            </tr>
            @endif
            @if($houseType)
            <tr> 
              <td><span>Дом</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $houseType->title }}</span></td>
            </tr>
            @endif
            @if(optional($apartment->custom_attributes)->pantry)
            <tr>
              <td><span>Кладовая</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ optional($apartment->custom_attributes)->pantry }} м²</span></td>
            </tr>
            @endif
            @if($apartment->apartmentDecorations->isNotEmpty())
            <tr>
              <td><span>Отделка</span></td>
              <td>
                @foreach($apartment->apartmentDecorations as $apartmentDecoration)
                  {{ $apartmentDecoration->title }}
                @endforeach
              </td>
            </tr>
            @endif
            @if($apartment->apartmentTypes->isNotEmpty())
            <tr>
              <td><span>Особенности</span></td>
              <td>
                @foreach($apartment->apartmentTypes as $apartmentType) 

                  {{ $apartmentType->title }} <br>


                @endforeach
              </td>
            </tr>
            @endif
            @if(optional($apartment->custom_attributes)->special_offer)
            <tr>
              <td><span>Акция</span></td>
              <td>{{ optional($apartment->custom_attributes)->special_offer }}</td>
            </tr>
            @endif
            @if($apartment->completion_term_label)
            <tr>
              <td><span>Срок сдачи</span></td>
              <td><span class="b-title-4 text-dark-gray">{{ $apartment->completion_term_label }}</span></td>
            </tr>
            @endif
          </table>
          {{--<div class="b-product__row">
            <img class="b-product__img" src="https://placehold.co/200x161" alt="" role="presentation"/>
            <span class="b-product__basement-label">План <br class="transfer"> подвала</span>
            <a class="b-btn b-btn_lg b-btn_transparent" href="#" data-fancybox="transfer" data-caption="Планировка погреба">
              <span>Смотреть</span>
              <img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
            </a>
          </div>--}}
        </div>
      </div>
    </div>
    
@if($apartment->show_price)
        <section class="b-s-product-widget"  data-currency-widget="widget-{{ $apartment->id }}">
          <div class="b-s-product-widget__scroll">
            <div class="l-container-fix-r">
              <div class="b-product-widget">
                @if($apartment->priceMUsd > 0 || $apartment->priceMByn > 0)
                <div class="b-product-widget__btns" data-mobile-visible data-currency-control="all">
                  <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd"><span>$</span></button>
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
                        <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd"><span>$</span></button>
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
                        <button class="b-product-widget__btn-currency" type="button" data-btn-currency-type="usd"><span>$</span></button>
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
                      {{ number_format($apartment->price_byn, 0, '.', ' ') }}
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
    
    <section class="b-section">
      <div class="l-container-fix-r">
        <table class="b-floor-plan"> 
          <tr>  
            <td>
              <span class="text-beige">* Цены указаны в у.е. ориентировочно. <br /> Расчет производится в белорусских рублях по курсу Нацбанка.</span>
            </td>
            <td> 
              <div class="b-floor-plan__row">
                <img class="b-floor-plan__img" src="{{ optional($floor->image)->getUrl('plan') }}" alt="" role="presentation"/>
                <span class="b-title-5 b-floor-plan__title">План этажа</span>
                <a class="b-btn b-btn_lg b-btn_transparent" href="{{ $floor->href }}">
                  <span>Смотреть</span>
                  <img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
                </a>
              </div>
            </td>
          </tr>
        </table>
      </div>
    </section>
          <div class="l-container-fix-r">
            <!--new blck calculator-->

        @if(!$description && $apartment->show_price && $apartment->price > 0)

        <div class="p-credit-calculator">
          <div class="b-section-calculator" data-apartment-id="{{ $apartment->id }}">
            <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">Кредитный  <br/><span class="text-dark-gray">калькулятор</span></span>
            </div>
            <div class="b-grid-list">
              <div class="b-grid-list__left">
                <div class="b-grid-list__block-title">Параметры кредита
                </div>
                <p class="b-grid-list__subtext">Стоимость в USD указана справочно. Все расчеты производятся в BYN по курсу НБРБ. 
                </p>
                <div class="b-grid-list__calc">
                  <div class="b-grid-list__currency"><span class="b-grid-list__currency-text">Расчет в</span>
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
                            data-value="byn">
                                <svg class="dropdown-icon__currency-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g>
                                        <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#86807D" />
                                    </g>
                                </svg>
                            </a>
                            
                            <a class="b-dropdown__link"
                            data-dropdown-link="true"
                            data-value="usd">$</a>
  
                        </div>
                    </div>
                  </div>
                </div>
                <div class="b-grid-list__calc-item">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Стоимость квартиры</label>
                    <div class="slider-frame-wrapper" data-slider-min="10" data-slider-max="1000000" data-slider-start="{{ number_format($apartment->price_byn, 0,'.', '') }}" data-slider-step="1" data-slider-format="true" data-slider-type="price">
                      <div class="slider-frame">
                        <div class="slider-header">
                          <div class="slider-value-editable" contenteditable="true" data-slider-value="true">{{ number_format($apartment->price_byn, 0, '.', ' ') }}</div><span class="slider-suffix">BYN</span>
                        </div>
                        <div class="slider-track-container">
                          <div class="slider-track" data-slider-element="true"></div>
                        </div>
                      </div>
                      <input class="slider-input-hidden" type="hidden" name="apartment_price" value="{{ number_format($apartment->price_byn, 0, '.', '') }}" data-slider-input="true">
                    </div>
                  </div>
                </div>
                <div class="b-grid-list__calc-item">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Срок ипотеки</label>
                    <div class="slider-frame-wrapper" data-slider-min="1" data-slider-max="30" data-slider-start="20" data-slider-step="1" data-slider-format="false" data-slider-type="years">
                      <div class="slider-frame">
                        <div class="slider-header">
                          <div class="slider-value-editable" contenteditable="true" data-slider-value="true">13</div><span class="slider-suffix">лет</span>
                        </div>
                        <div class="slider-track-container">
                          <div class="slider-track" data-slider-element="true"></div>
                        </div>
                      </div>
                      <input class="slider-input-hidden" type="hidden" name="mortgage_term" value="13" data-slider-input="true">
                    </div>
                    <!--<div class="slider-buttons">
                      <button class="slider-button" type="button" data-slider-value="10">10 лет</button>
                      <button class="slider-button" type="button" data-slider-value="20">20 лет</button>
                      <button class="slider-button" type="button" data-slider-value="30">30 лет</button>
                    </div>-->
                  </div>
                </div>
                <div class="b-grid-list__calc-item">
                  <div class="b-grid-list__slider-group">
                    <label class="slider-label">Первоначальный взнос</label>
                    <div class="slider-frame-wrapper" data-slider-min="0" data-slider-max="900000" data-slider-start="25000" data-slider-step="1" data-slider-format="true" data-slider-type="deposit">
                      <div class="slider-frame">
                        <div class="slider-header">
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
                </div>
                <a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-btn-h-mob" href="#">Рассчитать платеж</a>
                <a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-next-slide b-btn-h-desk" href="#">Выбрать банк<img class="b-btn__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation"/></a>
                <p class="b-grid-list__text-note">Расчёт является ориентировочным. Точные условия уточняйте у менеджера.</p>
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
                    id="{{ $credit->id . $apartment->id }}" 
                    name="radio" 
                    data-p1_percent="{{ $credit->p1_percent }}" 
                    data-p1_duration="{{ $credit->p1_duration }}" 
                    data-delay="{{ (int) ($credit->delay ?? 0) }}"
                    data-p2_percent="{{ $credit->p2_percent }}" 
                    data-duration="{{ $credit->duration / 12 }}" 
                    data-payment_type="{{ $credit->is_annuity ? 'annuit' : ($credit->is_differentiated ? 'diff' : '') }}"
                    data-deposit="{{ $credit->deposit }}" {{ request()->get('credit', 0) == $credit->id ? 'checked' : '' }}
                    />
                    <label class="b-radiobox__label" for="{{ $credit->id . $apartment->id }}" style="background: #F5F5F5;">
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
      @else

      {!! $description !!}

      @endif

        <!--new blck calculator END-->
        </div>
  </div>
</div>

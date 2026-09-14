@extends('index2024.layouts.layout', ['body_class' => 'p-housing-types'])

@section('content')
  <div class="l-container-fix-r">
    @foreach($apartmentsData as $data)
    @php
        $apartment = $data['apartment'];
        $floor = $data['floor'];
        $houseType = $data['houseType'];
        $sameApartments = $data['sameApartments'];
        $purchaseTerms = $data['purchaseTerms'];
        $seoDescription = $data['seoDescription'];
    @endphp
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
            <img class="b-compass b-product__compass" src="{{ optional($apartment->compassImage)->getUrl('compass') }}"> @elseif($floor->compassImage ?? false)
            <img class="b-compass b-product__compass" src="{{ optional($floor->compassImage)->getUrl('compass') }}"> @endif

        </div>
        <div class="b-product__right">
            <table class="b-product-table">
                <tbody>
                    <tr>
                        <td> <span class="b-title-table">{{ $apartment->title }}</span></td>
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
                    @endif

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

                    @if($apartment->rooms)
                    <tr>
                        <td>
                            <span>Комнаты</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->rooms }}</span>
                        </td>
                    </tr>
                    @endif
                    
                    @if($floor->floor_number ?? false)
                    <tr>
                        <td>
                            <span>Этаж</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $floor->floor_number }} из {{ $houseType->floors->where('entrance_number', $floor->entrance_number)->last()->floor_number ?? '' }}</span>
                        </td>
                    </tr>
                    @endif
                    
                    @if($floor->entrance_number ?? false)
                    <tr>
                        <td>
                            <span>Подъезд</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $floor->entrance_number }}</span>
                        </td>
                    </tr>
                    @endif
                    
                    @if($houseType)
                    <tr>
                        <td>
                            <span>Дом</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $houseType->title }}</span>
                        </td>
                    </tr>
                    @endif
                    
                    @if(optional($apartment->custom_attributes)->pantry)
                    <tr>
                        <td>
                            <span>Кладовая</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ optional($apartment->custom_attributes)->pantry }} м²</span>
                        </td>
                    </tr>
                    @endif
                    
                    @if($apartment->apartmentDecorations->isNotEmpty())
                    <tr>
                        <td>
                            <span>Отделка</span>
                        </td>
                        <td>
                            @foreach($apartment->apartmentDecorations as $apartmentDecoration)
                            <a class="b-btn b-title-4 text-l-green" href="#apartmentDecorations" data-anchor="true">
                                <span>{{ $apartmentDecoration->title }}</span>
                                <svg class="icon icon-arrow-down ">
                                    <use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
                                </svg>
                            </a>
                            @endforeach
                        </td>
                    </tr>
                    @endif
                    
                    @if($apartment->apartmentTypes->isNotEmpty())
                    <tr>
                        <td>
                            <span>Особенности</span>
                        </td>
                        <td>
                            @foreach($apartment->apartmentTypes as $apartmentType) 
                            <a class="b-btn b-title-4 text-l-green" href="#apartmentTypes" data-anchor="true">
                                <span>{{ $apartmentType->title }}</span>
                                <svg class="icon icon-arrow-down ">
                                    <use xlink:href="/assets/index2024/img/sprite.svg#arrow-down"></use>
                                </svg>
                            </a>
                            @endforeach
                        </td>
                    </tr>
                    @endif
                    
                    @if(optional($apartment->custom_attributes)->special_offer)
                    <tr>
                        <td>
                            <span>Акция</span>
                        </td>
                        <td>
                            {{ optional($apartment->custom_attributes)->special_offer }}
                        </td>
                    </tr>
                    @endif
                    
                    @if($apartment->completion_term_label)
                    <tr>
                        <td>
                            <span>Срок сдачи</span>
                        </td>
                        <td>
                            <span class="b-title-4 text-dark-gray">{{ $apartment->completion_term_label }} </span>
                        </td>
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
      
		<section class="b-s-product-widget" data-currency-widget="widget-{{ $apartment->id }}">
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
    @endforeach
  </div>
        <section class="b-investments-consultations">
        <div class="l-container-fix-c">
          <span class="b-label-title b-label-title_white-brand">
            <img class="b-label-title__icon" src="../img/ico-flower.svg" alt="" role="presentation"/>
            <span>консультации</span>
          </span>
          <div class="b-investments-consultations__title-wrap">
            <span class="b-title-2 b-title-2_content-md text-dust-beige">Есть вопросы? <br> 
            <span class="text-dust">Оставьте заявку</span></span>
            <span class="b-investments__text b-investments__text_text-16 b-investments__text_24-40">Заполните форму и выберите предпочтительный способ связи. <br> В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.</span>
            <form class="b-form b-s-callback__form b-s-callback__form_full _form" action="{{ route('index.form', 'callback') }}" data-success_popup="success_request">
              <div class="b-form__grid">
                <div class="b-form__grid-col">
                  <input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
                </div>
                <div class="b-form__grid-col">
                  <input class="b-input" type="text" placeholder="Телефон" name="phone" data-mask="+375 (99) 999-99-99"/>
                </div>
              </div>
              <div class="b-form__btm">
                <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand" type="submit">Отправить заявку
                </button>
                <p class="b-form__caption">Нажимая на кнопку, вы принимаете<br> <a href='/pages/usloviya-obrabotki'>условия обработки персональных данных</a> 
                </p>
              </div>
            </form>
          </div>
        </div>
      </section>
@endsection

<style>
 .l-header__wrap{
    display:none;
 }
 .l-footer{
    display:none;
 }
 .l-common-wrap{
    padding-top: 0px !important;
 }
</style>

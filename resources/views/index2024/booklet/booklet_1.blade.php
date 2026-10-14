<header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <div class="b-booklet-wrapper__grid-cl-2">
        <div class="b-booklet-wrapper__left">
          <div class="b-booklet-wrapper__title-wrap">
            <span class="b-title">{{ $apartment->title ?? '' }}</span>
            <span class="b-caption">{{ $apartment->statusData()->title ?? '' }}</span>
          </div>
          <div class="b-booklet-wrapper__img-wrap">

            @if(!empty($images['compass'] ?? null))
              <img class="b-booklet-wrapper__compass" src="{{ $images['compass'] }}" role="presentation"/>
            @endif

            @if(!empty($images['apartmentCompareImage'] ?? null))
              <img class="b-booklet-wrapper__main-img" src="{{ $images['apartmentCompareImage'] }}" role="presentation" style="width: 500px"/>
            @endif

          </div>
        </div>

        <div class="b-booklet-wrapper__right">
        <span class="b-booklet-wrapper__notification">Информация актуальна на {{ $date ?? '' }}</span>
        @if(($apartment->status ?? null) != 5)
          <div class="b-booklet-wrapper__price-blk">
            <div class="b-booklet-wrapper__price-item"><span class="b-booklet-wrapper__label">Метр <br> квадратный*</span>
              <div class="b-booklet-wrapper__value-wrap">
                <span class="b-booklet-wrapper__value-usd">$ {{ number_format($apartment->priceMUsd ?? 0, 0,'.', ' ') }}</span>
                <span class="b-booklet-wrapper__value-byn">
                  <svg class="icon-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: inline-block; margin-left: 4px;">
                      <g>
                          <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#504d4f"></path>
                      </g>
                  </svg>
                  {{ number_format($apartment->priceMByn ?? 0, 0,'.', ' ') }}
                </span>
              </div>
            </div>
            <div class="b-booklet-wrapper__price-item"><span class="b-booklet-wrapper__label">Стоимость <br> квартиры*</span>
              <div class="b-booklet-wrapper__value-wrap">
                <span class="b-booklet-wrapper__value-usd">$ {{ number_format($apartment->priceUsd ?? 0, 0,'.', ' ') }}</span>
                <span class="b-booklet-wrapper__value-byn">
                  <svg class="icon-byn" width="10" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: inline-block; margin-left: 4px;">
                      <g>
                          <path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="#504d4f"></path>
                      </g>
                  </svg>
                  {{ number_format($apartment->priceByn ?? 0, 0,'.', ' ') }}
                </span>
              </div>
            </div>
          </div>
          @endif
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Площадь, м.кв.</span><span class="b-booklet-wrapper__value">{{ $apartment->square_value ?? '' }}</span>
          </div>
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Комнаты</span><span class="b-booklet-wrapper__value">{{ $apartment->rooms ?? '' }}</span>
          </div>
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Этаж</span><span class="b-booklet-wrapper__value">{{ $floor->floor_number ?? '' }}</span>
          </div>
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Подъезд</span><span class="b-booklet-wrapper__value">{{ $floor->entrance_number ?? '' }}</span>
          </div>
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Дом</span><span class="b-booklet-wrapper__value">{{ $houseType->title ?? '' }}</span>
          </div>
          @if(($apartment->apartmentDecorations ?? collect())->isNotEmpty())
            @foreach($apartment->apartmentDecorations as $apartmentDecoration)
              <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Отделка</span><span class="b-booklet-wrapper__value b-cl-green">{{ $apartmentDecoration->title ?? '' }}</span>
              </div>
            @endforeach
          @endif
          @foreach(($apartment->apartmentTypes ?? collect()) as $apartmentType)
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Особенности</span><span class="b-booklet-wrapper__value b-cl-green">{{ $apartmentType->title ?? '' }}</span>
          </div>
          @endforeach
          @if(!empty($apartment->completion_term_label))
          <div class="b-booklet-wrapper__params-wrap"><span class="b-booklet-wrapper__label">Срок сдачи</span><span class="b-booklet-wrapper__value">{{ $apartment->completion_term_label }}</span>
          </div>
          @endif
        </div>
      </div>
    </div>
    <div class="b-bottom-wrap"><span class="b-bottom-text">Зеленая гавань — продажа квартир от застройщика. Сайт zelgavan.by</span>
    </div><svg height="0">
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
</svg>

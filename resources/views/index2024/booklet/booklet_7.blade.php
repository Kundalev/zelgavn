    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <div class="b-buying-terms">
        <div class="b-buying-terms__title-wrap"><span class="b-buying-terms__title">Выгодные условия покупки</span>
        </div>
        <div class="b-buying-terms__wrap">

          <div class="b-buying-terms__item"><img class="b-buying-terms__img" src="../img/booklet-h.svg" alt="" role="presentation"/>
            <div class="b-buying-terms__info">
              <p class="b-buying-terms__info-title">Риэлт-услуги
              </p>
              <p class="b-buying-terms__info-text">{{ $purchaseTermsShort['realt'] ?? 'Быстрый переезд, благодаря «А-100 Риэлт»' }}
              </p>
            </div>
          </div>

          <div class="b-buying-terms__item"><img class="b-buying-terms__img" src="../img/booklet-60.svg" alt="" role="presentation"/>
            <div class="b-buying-terms__info">
              <p class="b-buying-terms__info-title">Рассрочка от застройщика
              </p>
              <p class="b-buying-terms__info-text">{{ $purchaseTermsShort['rassrochka'] ?? 'До 5 лет. Первоначальный взнос от 40 %' }}
              </p>
            </div>
          </div>

          <div class="b-buying-terms__item"><img class="b-buying-terms__img" src="../img/booklet-$.svg" alt="" role="presentation"/>
            <div class="b-buying-terms__info">
              <p class="b-buying-terms__info-title">Кредиты
              </p>
              <p class="b-buying-terms__info-text">{{ $purchaseTermsShort['credits'] ?? 'От 2% до 25 лет. Первоначальный взнос от 10%' }}
              </p>
            </div>
          </div>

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

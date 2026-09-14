    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <div class="b-booklet-wrapper__main-contaner"><span class="b-booklet-wrapper__title">{{ $apartment->title }} на этаже</span>
        <div class="b-booklet-wrapper__img-wrap">

          <img class="b-booklet-wrapper__compass"
          src="{{ $images['compass'] }}"
          role="presentation"/>


          <div class="b-booklet-wrapper__img-container">
            <img class="b-booklet-wrapper__main-img"
            style="filter:sephia;"
            src="{{ $images['floorImage'] }}" 
            width="675"
            height="545" 
            role="presentation"/>
            <svg class="svg-overlay" viewBox="0 0 1115 900" xmlns="http://www.w3.org/2000/svg">
              {!! $svg !!}
            </svg>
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

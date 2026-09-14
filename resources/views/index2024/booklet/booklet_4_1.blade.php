    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <div class="b-booklet-wrapper">
      <span class="b-booklet-wrapper__title">{{ $houseType->title }}</span>

      <img class="b-booklet-wrapper__hero-img" 
        src="{{ $images['houseMainImage2'] }}"
        width="1019"
        height="357"
        role="presentation"/>
        
        @if(!empty($tabs[1]['title']) && !empty($tabs[1]['content']))      

        <div class="b-booklet-wrapper__flex">
          <div class="b-booklet-wrapper__item">
            <span class="b-label-title b-label-title b-label-title_green">
              <img class="b-label-title__icon" src="../img/ico-flower-white.svg" alt="" role="presentation">
              <span>{!! $tabs[1]['title'] !!}</span>
            </span>
            <div class="b-booklet-wrapper__info-wrap">
              <span class="b-booklet-wrapper__info-text">
                  {!! $tabs[1]['content'] !!}
              </span>
            </div>
          </div>
        </div>

        @endif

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

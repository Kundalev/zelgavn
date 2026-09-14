    <header class="b-header"><img class="b-header__logo" src="../img/logo-colored.svg" alt="" role="presentation"/>
      <div class="b-header__items">
        <div class="b-header__item"><span class="b-header__label"> <img class="b-header__icon" src="../img/home-g.svg" alt="" role="presentation"/><span class="b-header__caption">Офис продаж</span></span><span class="b-header__text">ЖК Зеленая гавань, бул. Зеленой гавани, 5</span>
        </div>
        <div class="b-header__item"><span class="b-header__label"><img class="b-header__icon" src="../img/tel-gr.svg" alt="" role="presentation"/></span><span class="b-header__text">+375 (29) 644 60 15</span>
        </div>
      </div>
    </header>
    <style>
      .b-booklet-wrapper__text-gr{
        p:last-child{
          margin-bottom: 16px;
          font-size: 16px;
          line-height: 1.5;
          color: #504d4f;
        }
      }
    </style>

    @foreach($apartment->apartmentDecorations as $apartmentDecoration)
    <div class="b-booklet-wrapper"><span class="b-booklet-wrapper__title">Отделка {{ $apartmentDecoration->title }}, {{ mb_strtolower($apartment->title) }}</span>
      <div class="b-booklet-wrapper__grid-50">
        <div class="b-booklet-wrapper__grid-left">
          <div class="b-booklet-wrapper__text-gr">
                {!! $decorationContent['content'] !!}
          </div>
           @foreach($decorationContent['blocks'] as $block)
          <div class="b-booklet-wrapper__item-wrap">
            <p class="b-booklet-wrapper__item-title">{{ $block['title'] }}</p>
            <div class="b-booklet-wrapper__item-text">
                {!! $block['items_text'] !!}
            </div>
          </div>
            @endforeach
        </div>
        <div class="b-booklet-wrapper__grid-right"><img class="b-booklet-wrapper__grid-right-img" src="{{ $images['houseDecoration'] }}" alt="" role="presentation" height="550"/>
        </div>
      </div>
    </div>
    @endforeach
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

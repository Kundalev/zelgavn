@php($houseImage = $house->images->firstWhere('type','main'))
<article class="b-property-card">
  <div class="b-property-card__labels">
    <div class="b-realt-item b-realt-item_green b-property-card__label"><span>{{ $formatLabel }}</span></div>
  </div>
  <div class="b-property-card__info-wrap">
    @if((float)$house->square_value > 0)
      <span class="b-text-icon"><span>{{ $house->square_value }} м²</span></span>
    @endif
    @if($house->quarters->isNotEmpty())
      <span class="b-text-icon"><span>{{ $house->quarters->first()->shortTitle }}</span></span>
    @endif
  </div>
  <a class="b-property-card__carousel-wrap" href="{{ $house->href }}">
    <span class="b-property-card__carousel">
      <span class="b-property-card__slide">
        @if($houseImage)
          <img height="184" class="b-property-card__img" src="{{ $houseImage->getUrl('preview_menu') }}" alt="{{ $house->title }}" loading="lazy">
        @endif
      </span>
    </span>
  </a>
  <div class="b-property-card__content">
    <div class="b-property-card__head"><span class="b-title-4">{{ $house->title }}</span></div>
    <div class="b-property-card__btns">
      <a class="b-btn b-btn_lg b-btn_transparent" href="{{ $house->href }}">Подробнее о доме</a>
    </div>
  </div>
</article>

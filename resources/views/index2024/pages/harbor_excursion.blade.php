@extends('index2024.layouts.layout', ['body_class' => 'p-housing-formats'])

@section('content')

    <div class="l-container-fix-r"> 
        <nav class="b-breadcrumbs"><a class="b-breadcrumbs__item" href="/">Главная</a><span class="b-breadcrumbs__item b-breadcrumbs__item_current">Экскурсия</span>
        </nav><span class="b-title-big-2 b-title-big-2_content text-dark-gray"><span class="text-dust">Экскурсия</span> в <br />Зеленую гавань</span>
      </div>
      <section class="b-s-presintation cut-line-top mb-120 b-art-c">
        <div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
          <svg class="icon icon-scroll ">
            <use xlink:href="/img/sprite.svg#scroll"></use>
          </svg>
        </div>
        <div class="b-s-presintation__img-wrap"> 
          <div class="b-s-presintation__logo-home">
          </div>
          @foreach($singlePhotoSliders as $photo)
            <img class="b-s-presintation__img" src="{{ optional($photo->image)->getUrl('index') }}" alt="" role="presentation"/>
          @endforeach
            <img class="b-s-presintation__img__green-pattern" src="/img/pattern-green.svg" alt="" role="presentation"/>
          </div>
      </section>
      <section class="b-section mb-60 b-art-c">
        <div class="l-container-fix">
          <div class="b-text b-text_lg">
            {!! $article->custom_attributes->desc  !!}
          </div>
        </div>
      </section>
      <section class="b-section b-section-art-c">
        <div class="l-container-fix-r">
          <div class="b-articles-c"> 
@php
    $count = min(count($cards), count($icons));
@endphp

@for($i = 0; $i < $count; $i++)
    @php
        $card = $cards[$i];
        $icon = $icons[$i];
    @endphp
    <div class="b-article-c"> 
        <a class="b-article-c__img-wrap" href="#"> 
            <img class="b-article-c__img" src="{{ optional($card->image)->getUrl('index') }}" alt="" role="presentation"/>
            <img class="b-article-c__icon-abs" src="{{ optional($icon->image)->getUrl('index') }}" alt="" role="presentation"/>
        </a>
        <div class="b-article-c__title">
            <p>{{ $card->custom_attributes->title }} </p>
        </div>
        <div class="b-article-c__text"> 
            <p> {{ $card->custom_attributes->description }} </p>
        </div>
        <a class="b-btn b-btn_lg b-btn_brand b-article__btn mt-auto im-popup-link snow-bg snow-top-first" href="/popups/callback" data-form_name="Форма записи на экскурсию">Записаться на экскурсию </a>
    </div>
@endfor
          </div>
        </div>
      </section>
      <section class="b-section-art-info cut-line-top">
        <div class="l-container-fix-r">
          <div class="b-art-wrap">
            <div class="b-art-wrap__blc-brown"><img src="/img/ico-flower.svg" alt="" role="presentation"/><span>НАШЕ ПРЕДЛОЖЕНИЕ</span>
            </div><span class="b-title-2 b-title-2_content-md b-text-dust b-art__title">{{ $article->custom_attributes->title1 }}  <br><span class="nope-text-dust-beige b-art__extra">{{ $article->custom_attributes->title2 }} </span></span>
            <div class="b-art__body">
			@foreach($offers as $offer)
              <div class="b-art__item">
                <div class="b-art__img-wrap"><img class="b-art__img" src="{{ optional($offer->image)->getUrl('index') }}" alt="" role="presentation"/>
                </div>
                <div class="b-art__text">
                  <p>{{ $offer->custom_attributes->description }}</p>
                </div>
              </div>
			@endforeach
            </div>
          </div>
        </div>
      </section>
      <div class="b-variants overflow-h">
        <div class="l-container-fix">
          <div class="b-arrows" data-arrows-offer-carousel="true"> 
            <button class="b-btn b-btn_transparent b-arrows__btn" type="button"> 
              <svg class="icon icon-arrow-prev ">
                <use xlink:href="/img/sprite.svg#arrow-prev"></use>
              </svg>
            </button>
            <button class="b-btn b-btn_transparent b-arrows__btn" type="button"> 
              <svg class="icon icon-arrow-next ">
                <use xlink:href="/img/sprite.svg#arrow-next"></use>
              </svg>
            </button>
          </div>
          <div class="b-offer-carousel">
            <div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
              @foreach($slides as $slide)
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url({{ optional($slide->image)->getUrl('index') }});"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
              @endforeach
            </div>
          </div>


          
        </div>
      </div>
    	
	{{-- @include('index2024.partials.purchase_terms') --}}
	@include('index2024.partials.construction_progress')
	@include('index2024.partials.excursion', ['formName' => 'Форма записи на экскурсию'])
@endsection
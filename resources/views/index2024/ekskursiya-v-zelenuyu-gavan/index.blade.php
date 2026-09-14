@extends('index2024.layouts.layout', ['body_class' => 'p-housing-formats'])

@section('content')

    <div class="l-container-fix-r"> 
        <nav class="b-breadcrumbs"><a class="b-breadcrumbs__item" href="#">Link</a><a class="b-breadcrumbs__item" href="#">Link</a><a class="b-breadcrumbs__item" href="#">Link</a><span class="b-breadcrumbs__item b-breadcrumbs__item_current">Last link</span>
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
          </div><img class="b-s-presintation__img" src="/img/bg-excursion.jpg" alt="" role="presentation"/><img class="b-s-presintation__img__green-pattern" src="/img/pattern-green.svg" alt="" role="presentation"/>
        </div>
      </section>
      <section class="b-section mb-60 b-art-c">
        <div class="l-container-fix">
          <div class="b-text b-text_lg">
            <p>Приглашаем на прогулку по жилому комплексу «Зеленая гавань»! <br> Мы подготовили 2 способа посещения «Зеленой гавани»:</p>
          </div>
        </div>
      </section>
      <section class="b-section b-section-art-c">
        <div class="l-container-fix-r">
          <div class="b-articles-c"> 
            <div class="b-article-c"> <a class="b-article-c__img-wrap" href="#"> <img class="b-article-c__img" src="https://placehold.co/468x248" alt="" role="presentation"/><img class="b-article-c__icon-abs" src="/img/human-walk.svg" alt="" role="presentation"/></a>
              <div class="b-article-c__title">
                <p>Пешая экскурсия </p>
              </div>
              <div class="b-article-c__text"> 
                <p>Идеально подойдет как для первого знакомства с Зеленой гаванью, так и для тех, кто хочет определиться с форматом жилья  </p>
              </div><a class="b-btn b-btn_lg b-btn_brand b-article__btn mt-auto im-popup-link snow-bg snow-top-first" href="/popups/callback">Записаться на экскурсию </a>
            </div>
            <div class="b-article-c"> <a class="b-article-c__img-wrap" href="#"> <img class="b-article-c__img" src="https://placehold.co/468x248" alt="" role="presentation"/><img class="b-article-c__icon-abs" src="/img/bike.svg" alt="" role="presentation"/></a>
              <div class="b-article-c__title">
                <p>Экскурсия на самокатах </p>
              </div>
              <div class="b-article-c__text"> 
                <p>Динамичный и удобный формат, который подойдет для небольших компаний и для тех, кто приехал один</p>
              </div><a class="b-btn b-btn_lg b-btn_brand b-article__btn mt-auto im-popup-link snow-bg snow-top-first" href="/popups/callback">Записаться на экскурсию </a>
            </div>
          </div>
        </div>
      </section>
      <section class="b-section-art-info cut-line-top">
        <div class="l-container-fix-r">
          <div class="b-art-wrap">
            <div class="b-art-wrap__blc-brown"><img src="/img/ico-flower.svg" alt="" role="presentation"/><span>НАШЕ ПРЕДЛОЖЕНИЕ</span>
            </div><span class="b-title-2 b-title-2_content-md b-text-dust b-art__title">В формате  <br><span class="nope-text-dust-beige b-art__extra">экскурсии вы: </span></span>
            <div class="b-art__body">
              <div class="b-art__item">
                <div class="b-art__img-wrap"><img class="b-art__img" src="/img/art-house.svg" alt="" role="presentation"/>
                </div>
                <div class="b-art__text">
                  <p>Узнаете подробнее о доступных форматах недвижимости и планах развития района</p>
                </div>
              </div>
              <div class="b-art__item">
                <div class="b-art__img-wrap"><img class="b-art__img" src="/img/art-house-2.svg" alt="" role="presentation"/>
                </div>
                <div class="b-art__text">
                  <p>Посетите готовые объекты и шоурум с отделкой, визуализируя, как может выглядеть ваш будущий дом</p>
                </div>
              </div>
              <div class="b-art__item">
                <div class="b-art__img-wrap"><img class="b-art__img" src="/img/art-tree.svg" alt="" role="presentation"/>
                </div>
                <div class="b-art__text">
                  <p>Ощутите на личном опыте комфорт городской жизни на природе</p>
                </div>
              </div>
              <div class="b-art__item">
                <div class="b-art__img-wrap"><img class="b-art__img" src="/img/art-dialog.svg" alt="" role="presentation"/>
                </div>
                <div class="b-art__text">
                  <p>Получите ответы на все интересующие вас вопросы</p>
                </div>
              </div>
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
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url(https://placehold.co/520x556);"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url(https://placehold.co/520x556);"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url(https://placehold.co/520x556);"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url(https://placehold.co/520x556);"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
              <div>
                <article class="b-card-offer b-card-offer_third" style="background-image: url(https://placehold.co/520x556);"><a class="b-card-offer__layout-link" href="#"></a>
                </article>
              </div>
            </div>
          </div>
        </div>
      </div>
    	
	{{-- @include('index2024.partials.purchase_terms') --}}
	@include('index2024.partials.construction_progress')
	@include('index2024.partials.excursion')
@endsection
@extends('index2024.layouts.layout', ['body_class' => 'p-complete-rooms'])

@section('content')
<div class="l-common-wrap">
  {{-- ============================================ --}}
  {{-- СЛАЙДЕР                                   --}}
  {{-- ============================================ --}}
  @if($sliderImages->isNotEmpty())
  <section class="b-s-comfortable-territory overflow-h cut-line-bottom">  
    <div class="b-s-comfortable-territory__top-content">
      <div class="l-container-fix">
        <div class="b-s-comfortable-territory__logo-wrap">
          <a class="b-logo" href="/">
            <img class="b-logo__icon" src="{{ asset('img/logo-colored-full-h.svg') }}" alt="" role="presentation"/>
          </a>
        </div>
        <div class="b-s-comfortable-territory__items-center">
          <span class="b-label-title b-label-title_light-green">
            <img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/>
            <span>Забота о комфорте</span>
          </span>
          <span class="b-title-2 b-title-2_content-md">
            {{ $page->title ?? 'Готовые квартиры' }}<br>
            <span class="text-l-beige">в Зеленой гавани</span>
          </span>
          <div class="b-s-comfortable-territory__text text-24-16">
            <p>Подобрали для вас несколько вариантов квартир и таунхаус с разными планировками и сценариями жизни:</p>
          </div>
        </div>
      </div>
    </div>
    <div class="b-s-comfortable-territory__gallery-wrap"> 
      <div class="b-territory-gallery" data-territory-gallery="true" data-play="true" data-timeout="3000"> 
        @foreach($sliderImages as $image)
          <div>
            <img class="b-territory-gallery__img" 
                @if($loop->index % 2 == 0) 
                  src="{{ $image->getUrl('square') }}" 
                  alt="{{ $page->title ?? 'Промо страница' }}" 
                  role="presentation"
                @else
                  src="{{ $image->getUrl('rectangle') }}" 
                  alt="{{ $page->title ?? 'Промо страница' }}" 
                  role="presentation"
                @endif/>
          </div>
        @endforeach
      </div>
    </div>
    <div class="b-s-comfortable-territory__line">
    </div>
  </section>
  @endif

  {{-- ============================================ --}}
  {{-- БЛОК С КВАРТИРАМИ                             --}}
  {{-- ============================================ --}}
  <section class="b-complete-rooms">
    <div class="l-container-fix-c">
      <div class="b-complete-rooms__label">Количество комнат
      </div>
      <div class="b-complete-rooms__tabs-btns-wrap">
        <button class="b-complete-rooms__tab-btn" data-tab-btn="all" data-tab-btn-active="true">Все
        </button>
        @if($apartment2Room)
        <button class="b-complete-rooms__tab-btn" data-tab-btn="tab-2">2<span class="b-complete-rooms__desktop-visible">-комнатная</span>
        </button>
        @endif
        @if($apartment3Room)
        <button class="b-complete-rooms__tab-btn" data-tab-btn="tab-3">3<span class="b-complete-rooms__desktop-visible">-комнатная</span>
        </button>
        @endif
        @if($apartment4Room)
        <button class="b-complete-rooms__tab-btn" data-tab-btn="tab-4">4<span class="b-complete-rooms__desktop-visible">-комнатная</span>
        </button>
        @endif
        @if($apartmentTownhouse)
        <button class="b-complete-rooms__tab-btn" data-tab-btn="tab-townhouse">Таунхаусы
        </button>
        @endif
      </div>
    </div>
    <div class="b-complete-rooms__tabs">
      
      {{-- ============================================= --}}
      {{-- ТАБ "ВСЕ" (карточки)                         --}}
      {{-- ============================================= --}}
      <div class="b-complete-rooms__tab-container" data-tab-panel="all">
        <div class="l-container">
          <div class="b-complete-rooms__grid">
            @php
              $allApartments = array_filter([$apartment2Room, $apartment3Room, $apartment4Room, $apartmentTownhouse]);
            @endphp
            @foreach($allApartments as $apartment)
              @include('index2024.apartments.uniq_card')
            @endforeach
          </div>
        </div>
      </div>

      {{-- ============================================= --}}
      {{-- 2-КОМНАТНАЯ                                    --}}
      {{-- ============================================= --}}
      @if($apartment2Room)
      <div class="b-complete-rooms__tab-container" data-tab-panel="tab-2">
        @include('index2024.promo.full_apartment', ['apartment' => $apartment2Room, 'description' => $description2Room, 'credits' => $credits])
      </div>
      @endif

      {{-- ============================================= --}}
      {{-- 3-КОМНАТНАЯ                                    --}}
      {{-- ============================================= --}}
      @if($apartment3Room)
      <div class="b-complete-rooms__tab-container" data-tab-panel="tab-3">
        @include('index2024.promo.full_apartment', ['apartment' => $apartment3Room, 'description' => $description3Room, 'credits' => $credits])
      </div>
      @endif

      {{-- ============================================= --}}
      {{-- 4-КОМНАТНАЯ                                    --}}
      {{-- ============================================= --}}
      @if($apartment4Room)
      <div class="b-complete-rooms__tab-container" data-tab-panel="tab-4">
        @include('index2024.promo.full_apartment', ['apartment' => $apartment4Room, 'description' => $description4Room, 'credits' => $credits])
      </div>
      @endif

      {{-- ============================================= --}}
      {{-- ТАУНХАУСЫ                                      --}}
      {{-- ============================================= --}}
      @if($apartmentTownhouse)
      <div class="b-complete-rooms__tab-container" data-tab-panel="tab-townhouse">
        @include('index2024.promo.full_apartment', ['apartment' => $apartmentTownhouse, 'description' => $descriptionTownhouse, 'credits' => $credits])
      </div>
      @endif
      
    </div>
  </section>

  {{-- ============================================ --}}
  {{-- КОНСУЛЬТАЦИИ                                 --}}
  {{-- ============================================ --}}
  <section class="b-investments-consultations">
    <div class="b-investments-consultations__line">
    </div>
    <div class="l-container-fix-c">
      <span class="b-label-title b-label-title_white-brand">
        <img class="b-label-title__icon" src="../img/ico-flower.svg" alt="" role="presentation"/>
        <span>консультации</span>
      </span>
      <div class="b-investments-consultations__title-wrap">
        <span class="b-title-2 b-title-2_content-md text-dust-beige">
          Понравился один <br> из вариантов? <br>
          <span class="text-dust">Оставьте заявку</span>
        </span>
        <span class="b-investments__text b-investments__text_text-16 b-investments__text_24-40">
          Заполните форму и мы свяжемся с вами, чтобы предложить удобное время консультации в офисе продаж
        </span>
        <form class="b-form b-s-callback__form b-s-callback__form_full _form" action="{{ route('index.form', 'callback') }}"  data-success_popup="success_request">
          <div class="b-form__grid">
            <div class="b-form__grid-col">
              <input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
            </div>
            <div class="b-form__grid-col">
              <div class="b-tel" data-js-tel="true">
                <div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
                  <div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
                  </div>
                </div><input class="b-input b-input_tel" type="text" placeholder="Телефон" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone" required>
              </div>
            </div>
          </div>
          <div class="b-form__btm">
            <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand" type="submit">Отправить заявку
            </button>
            <p class="b-form__caption">
              Нажимая на кнопку, вы принимаете<br>
              <a href='/pages/usloviya-obrabotki'>условия обработки персональных данных</a> 
            </p>
          </div>
          <input type="hidden" name="form_name" value="{{ $formName ?? 'Форма промо страница' }}">
        </form>
      </div>
    </div>
  </section>

  {{-- ============================================ --}}
  {{-- 3D ТУР                                        --}}
  {{-- ============================================ --}}
  <section class="b-s-tour-more">
    <div class="l-container-fix b-s-tour-more__container">
      <span class="b-label-title b-label-title_blur">
        <img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/>
        <span>3D-ТУР</span>
      </span>
      <span class="b-title-big-2 b-s-tour-more__title">Ход строительства</span>
      <a class="b-btn b-btn_lg b-btn_lg-pad b-btn_beige" href="#">
        <span>Смотреть</span>
        <img class="b-btn__icon" src="../img/arr-r-dust.svg" alt="" role="presentation"/>
      </a>
    </div>
  </section>
</div>

<div class="im-popups">
  @foreach($allApartments as $apartment)
  <div class="im-popup" id="a{{ $apartment->id }}" data-close-popup="true" data-static="true">
    <div class="im-popup-inside">
      <div class="b-popup b-popup_sm">
        <a class="b-popup__close">&#10008;</a>
        <div class="b-s-callback__title-wrap"><span class="b-popup-title">Преимущества</span></div>
        <div class="b-popup-list">
          <div class="b-advantages">
            <div class="b-advantages__img-wrap b-tagging b-tagging_status-{{ $apartment->statusData()->color_class }}"></div>
            <span class="b-advantages__label">{{ $apartment->statusData()->title }}</span>
          </div>
          @isset($apartment->apartmentTypes)
            @foreach ($apartment->apartmentTypes as $type)
            <div class="b-advantages">
              <div class="b-advantages__img-wrap">
                <img class="icon icon-trim" src="{{ optional($type->iconImage)->getUrl('icons') }}"/>
              </div>
              <div class="b-advantages__label">
                <span>{{ $type->short_title }}</span
                ><img
                  class="b-clue"
                  src="{{ asset('assets/index2024/img/clue.svg') }}"
                  data-tippy-content="{{ ($type->short_content) }}"
                  alt=""
                  role="presentation" />
              </div>
            </div>
            @endforeach
          @endisset
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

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
@endsection
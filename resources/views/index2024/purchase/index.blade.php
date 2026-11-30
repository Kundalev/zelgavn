@extends('index2024.layouts.layout', ['body_class' => 'p-credit-calculator'])

@section('content')
      <div class="l-container-fix-r"> 
        {{ Breadcrumbs::render('purchase-terms.index') }}
        <div class="b-top-group"><h1 class="b-title-big-2 b-title-big-2_inner-item text-dust">Выгодные <br/><span class="text-dark-gray">условия покупки</span></h1>
        </div>
        <div class="b-buying-conditions">
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <p class="b-conditions-item__title">Кредит
              </p>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/doc-$.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__bg-g">
                  <p class="b-conditions-item__text-subtext">до <span class="b-conditions-item__text-uppercase">25</span><br> лет
                  </p>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/coin.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Первоначальный взнос
                  </p>
                  <p class="b-conditions-item__description-text-g">от 0%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-sm.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Срок кредита
                  </p>
                  <p class="b-conditions-item__description-text-g">до 25 лет
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/graph.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Отсрочка платежа
                  </p>
                  <p class="b-conditions-item__description-text-g">до 24 месяцев
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <p class="b-conditions-item__title">Рассрочка <br> краткосрочная
              </p>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/clock-rotate-s.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__bg-g">
                  <p class="b-conditions-item__text-subtext">до <span class="b-conditions-item__text-uppercase">6</span><br> месяцев
                  </p>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/coin.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Первоначальный взнос
                  </p>
                  <p class="b-conditions-item__description-text-g">от 70%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-sm.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Срок рассрочки
                  </p>
                  <p class="b-conditions-item__description-text-g">до 6 месяцев
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/graph.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Увеличение стоимости
                  </p>
                  <p class="b-conditions-item__description-text-g">Нет
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <p class="b-conditions-item__title">Рассрочка до <br> конца строительства
              </p>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/clock-rotate-m.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__bg-g">
                  <p class="b-conditions-item__text-subtext">до конца <br> строительства
                  </p>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/coin.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Первоначальный взнос
                  </p>
                  <p class="b-conditions-item__description-text-g">от 40%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-sm.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Срок рассрочки
                  </p>
                  <p class="b-conditions-item__description-text-g">до конца строительства
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/graph.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Увеличение стоимости
                  </p>
                  <p class="b-conditions-item__description-text-g">Есть
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <p class="b-conditions-item__title">Рассрочка <br> длительная
              </p>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/clock-rotate-l.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__bg-g">
                  <p class="b-conditions-item__text-subtext">до <span class="b-conditions-item__text-uppercase">60</span><br> месяцев
                  </p>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/coin.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Первоначальный взнос
                  </p>
                  <p class="b-conditions-item__description-text-g">от 40%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-sm.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Срок рассрочки
                  </p>
                  <p class="b-conditions-item__description-text-g">до 60 месяцев
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/graph.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Увеличение стоимости
                  </p>
                  <p class="b-conditions-item__description-text-g">Есть
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <div class="b-conditions-item__title-wrap">
                <p class="b-conditions-item__title">Риэлт-услуги
                </p><span class="b-conditions-item__title-addition">Быстрый переезд, благодаря риэлт-услугам</span>
              </div>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/project-h.svg" alt="" role="presentation"/>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/arr-icon.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Быстрая и выгодная продажа вашей квартиры
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-fast.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Оперативное оформление
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/individual.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Индивидуальный подход
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-v.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Экономия времени и сил
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="b-conditions-item">
            <div class="b-conditions-item__top-wrap">
              <p class="b-conditions-item__title">Лизинг<!--<img class="b-conditions-item__title-img" src="../img/ASB.svg" alt="" role="presentation"/>-->
              </p>
              <div class="b-conditions-item__icon-wrap">
                <div class="b-conditions-item__bg-g"><img class="b-conditions-item__icon-cc" src="../img/doc-h.svg" alt="" role="presentation"/>
                </div>
              </div>
            </div>
            <div class="b-conditions-item__bottom-wrap">
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/quality.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Ставка
                  </p>
                  <p class="b-conditions-item__description-text-g">от 6.5%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/clock-sm.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Срок лизинга
                  </p>
                  <p class="b-conditions-item__description-text-g">до 240 месяцев (20 лет)
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/coin.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Авансовый платеж
                  </p>
                  <p class="b-conditions-item__description-text-g">от 10%
                  </p>
                </div>
              </div>
              <div class="b-conditions-item__bottom-item">
                <div class="b-conditions-item__bg-g-sm"><img class="b-conditions-item__icon-spec" src="../img/house-q.svg" alt="" role="presentation"/>
                </div>
                <div class="b-conditions-item__description-wrap">
                  <p class="b-conditions-item__description-text">Для чего подходит
                  </p>
                  <p class="b-conditions-item__description-text-g">Только для готовой недвижимости
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="b-btn-wrap">
          <a class="b-btn b-btn b-btn_lg b-btn b-btn b-btn_brand im-popup-link" data-href="{{ route('index.popup', 'financial_solution') }}">Подобрать финансовое решение</a>
        </div>
      </div>
      <div class="b-terms cut-line-top">
        <div class="l-container-fix-r">
          <div class="b-label-title-wrap"> <span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/><span>БАНКИ КРЕДИТОВАНИЯ</span></span>
          </div>
          <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">Условия <span class="text-dark-gray">кредитов</span></span>
          </div>
          <div class="b-terms-list">

          @foreach($credits as $credit)
            <div class="b-terms-item" data-accordion="parent"><img class="b-terms-item__title" src="{{ $credit->bank->getMainImage()->getUrl('main') }}" alt="" role="presentation"/>
              <div class="b-terms-item__info">
                <div class="b-terms-item__info-text-wrap">
                  <p class="b-terms-item__label">Ставка
                  </p>
                  <p class="b-terms-item__text">{{ $credit->p1_percent }}% @if($credit->p2_percent) - первые {{ $credit->p1_duration }} месяцев <br>  {{ $credit->p2_percent }}% - остальной срок @endif
                  </p>
                </div>
                <div class="b-terms-item__info-text-wrap">
                  <p class="b-terms-item__label">Срок кредита
                  </p>
                  <p class="b-terms-item__text">{{ $credit->duration }} месяцев ({{ $credit->duration / 12 }} лет)
                  </p>
                </div>
                <div class="b-terms-item__info-text-wrap">
                  <p class="b-terms-item__label">Первоначальный взнос
                  </p>
                  <p class="b-terms-item__text">от {{ $credit->deposit }}%
                  </p>
                </div>
                <div class="b-terms-item__info-text-wrap">
                  <p class="b-terms-item__label">Отсрочка платежа
                  </p>
                  <p class="b-terms-item__text">
                    @if($credit->delay != 0)
                      {{ $credit->delay }} месяцев
                    @else
                      нет
                    @endif
                  </p>
                </div>
              </div>
              <div class="b-terms-item__accordion-block" data-accordion="content">
                <div class="b-terms-item__accordion-item">
                  <p class="b-terms-item__label">Погашение
                  </p>
                  @if($credit->is_annuity)
                    <p class="b-terms-item__text">Аннуитетные платежи
                  @endif
                  @if($credit->is_differentiated)
                    <p class="b-terms-item__text">Дифференцированные платежи
                  @endif
                  </p>
                </div>
                <div class="b-terms-item__accordion-item">
                  <p class="b-terms-item__label">Обеспечение
                  </p>
                  <div class="b-terms-item__text">
                    {!! $credit->description !!}
                  </div>
                </div>
              </div>
              <div class="b-terms-item__btns-wrap"><a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn" href="{{ route('credit-calculator', ['credit' => $credit->id])}}">Рассчитать платеж</a>
                <button class="b-btn b-btn_lg b-btn_transparent b-icon-r-arrow-d" data-accordion="button">Подробнее
                </button>
              </div>
            </div>
          @endforeach

          </div>
          <div class="b-personal-selection d-max-sm-none"> 
            <div class="b-personal-selection__left"> <img class="b-personal-selection__img" src="../img/calculator.svg" alt="" role="presentation"/>
              <p>Рассчитайте ежемесячный платёж с помощью кредитного калькулятора</p>
            </div><a class="b-btn b-btn_lg b-btn_brand b-personal-selection__btn" href="{{ route('credit-calculator') }}">Рассчитать платеж</a>
          </div>
        </div>
      </div>
      
      <section class="b-a-q-section">
        @include('index2024.partials.callback', ['formName' => 'Форма консультации по фин инструментам'])
		<div class="l-container-fix-r">
          <div class="b-label-title-wrap"> <span class="b-label-title b-label-title_beige"><img class="b-label-title__icon" src="../img/flower.svg" alt="" role="presentation"/><span>ответы на вопросы</span></span>
          </div>
          <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">Часто задаваемые <br><span class="text-dark-gray">вопросы</span></span>
          </div>
          <div class="b-faq-list"> 
            <div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Рассматривают ли банки совокупный доход?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>При определении размера кредита и (или) оценке кредитоспособности возможно включение в совокупный доход супругов, детей, родных братьев и сестёр, родителей заявителя или супруги (супруга) заявителя.</p>
              </div>
            </div>
            <div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Нужны ли поручители при покупке в кредит?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>Поручители необходимы в большинстве случаев. Но в некоторых партнерских программах, при получении кредита в сумме, не превышающей 50% от стоимости жилого помещения, или в сумме до 160 000 BYN (включительно) поручители могут не потребоваться.</p>
              </div>
            </div>
            <div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Какой доход необходимо иметь, чтобы банк предоставил нужную сумму?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>Банк рассматривает заявку на предоставление кредита в индивидуальном порядке, если у заявителя недостаточно собственного дохода, могут потребоваться поручители.</p>
              </div>
            </div>
            <div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Какой стаж необходим для получения кредита?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>Непрерывный трудовой стаж не менее 3 месяцев</p>
              </div>
            </div>
            <div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Возможно ли досрочное погашение кредита?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>"Разрешается с условием соблюдения способов возврата (погашения), установленных кредитным договором."</p>
              </div>
            </div>
			<div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Могу ли я оформить кредит, если официально работаю не в Республике Беларусь?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>Получение кредита возможно, при предоставлении подтверждающих официальное трудоустройство документов (справка о доходах, трудовой договор, контракт, трудовая книжка) и их нотариального перевода, в случае оформления документа на иностранном языке.</p>
              </div>
            </div>
			<div class="b-faq" data-accordion="parent"> 
              <button class="b-btn b-faq__btn" data-accordion="button">Сколько поручителей необходимо для получения кредита?<span class="b-btn__plus"></span>
              </button>
              <div class="b-faq__content" data-accordion="content"> 
                <p>Данный вопрос рассматривается индивидуально банком, в зависимости от кредитоспособности заявителя (получателя кредита).</p>
              </div>
            </div>
          </div>
        </div> 
      </section>
@endsection




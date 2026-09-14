@extends('index2024.layouts.layout', ['body_class' => 'p-credit-calculator bg-white'])

@section('content')
      <div class="l-container-fix-r"> 
        <nav class="b-breadcrumbs"><a class="b-breadcrumbs__item" href="/">Главная</a><span class="b-breadcrumbs__item b-breadcrumbs__item_current">Кредитный калькулятор</span>
        </nav>
        <div class="b-section-calculator" data-scroll-to="data-scroll-to">
          <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">Кредитный  <br><span class="text-dark-gray">калькулятор</span></span>
          </div>
          <div class="b-grid-list">
            <div class="b-grid-list__left">
              <div class="b-grid-list__block-title">Параметры кредита</div>
              <p class="b-grid-list__subtext">
                Стоимость в USD указана справочно. Все расчеты производятся в BYN по курсу НБРБ.
              </p>
              <div class="b-switch-btn b-switch-btn_stone" data-currency-switch="data-currency-switch">
                <button class="b-switch-btn__btn is-active" data-currency-type="byn">
                  <span class="icon-byn">
                    <svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M9.99973 8.4696C9.99973 6.52068 8.25991 4.94086 6.11362 4.94086H3.12279V1.33333H8.62423V0H1.74813V7.79568H-0.00138855V9.1317H1.74813V12H3.12169L6.11389 11.9981C8.25879 11.9981 9.9986 10.4183 9.9986 8.4696H9.99973ZM3.12363 7.7949V6.27234C4.11872 6.27234 5.12962 6.2742 6.11445 6.2742C7.50079 6.2742 8.62535 7.25724 8.62535 8.4696C8.62535 9.68196 7.50129 10.6651 6.11445 10.6658H3.12363V9.13092H6.24837V7.7949H3.12363Z"
                        fill="#86807D"></path></svg></span
                  ><span>BYN</span>
                </button>
                <button class="b-switch-btn__btn" data-currency-type="usd">
                  <span class="icon-dollar">$</span><span>USD</span>
                </button>
                <button class="b-switch-btn__btn" data-currency-type="rub">
                  <span class="icon-rub">
                    <svg width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M5.21175 0C6.16723 1.59509e-06 7.0837 0.39716 7.75948 1.10483C8.43521 1.81277 8.81558 2.77358 8.81566 3.77469C8.81558 4.77579 8.43513 5.73586 7.75948 6.44374C7.08371 7.15154 6.16741 7.55022 5.21175 7.55022H2.70803V8.62046H5.80193V10.1115H2.70803V12H1.28644V10.1115H0V8.62046H1.28644V7.55022H0V6.05927H1.28644V1.48929H0V0H5.21175ZM2.70803 6.05927H5.21175C5.49812 6.05927 5.78173 6.00033 6.04633 5.88556C6.31097 5.77072 6.55194 5.60279 6.75438 5.39078C6.9569 5.17859 7.11787 4.92613 7.22746 4.64901C7.33696 4.37195 7.39401 4.07458 7.39406 3.77469C7.39403 3.47487 7.33694 3.17746 7.22746 2.90038C7.11789 2.62329 6.95689 2.37081 6.75438 2.15862C6.5518 1.94644 6.31086 1.77779 6.04633 1.66301C5.78177 1.54827 5.49805 1.48929 5.21175 1.48929H2.70803V6.05927ZM8.60981 3.52772V3.52113C8.60768 3.49255 8.60605 3.46396 8.60351 3.43551C8.60629 3.46613 8.6076 3.49695 8.60981 3.52772Z"
                        fill="#86807D"></path></svg></span
                  ><span>RUB</span>
                </button>
              </div>
              <div class="b-grid-list__calc-item">
                <div class="b-grid-list__slider-group">
                  <label class="slider-label">Стоимость квартиры</label>
                  <div
                    class="slider-frame-wrapper"
                    data-slider-min="1"
                    data-slider-max="1000000"
                    data-slider-start="65000"
                    data-slider-step="1"
                    data-slider-format="true"
                    data-slider-type="price">
                    <div class="slider-frame slider-frame-custom">
                      <div class="slider-header">
                        <div class="slider-value-editable" contenteditable="true" data-slider-value="true">
                          1 250 000
                        </div>
                        <span class="slider-suffix">BYN</span>
                      </div>
                      <div class="slider-track-container">
                        <div class="slider-track" data-slider-element="true"></div>
                      </div>
                    </div>
                    <input
                      class="slider-input-hidden"
                      type="hidden"
                      name="apartment_price"
                      value="1250000"
                      data-slider-input="true" />
                  </div>
                </div>
              </div>
              <div class="b-grid-list__calc-item">
                <div class="b-grid-list__slider-group">
                  <label class="slider-label">Срок ипотеки</label>
                  <div
                    class="slider-frame-wrapper"
                    data-slider-min="1"
                    data-slider-max="30"
                    data-slider-start="20"
                    data-slider-step="1"
                    data-slider-format="false"
                    data-slider-type="years">
                    <div class="slider-frame">
                      <div class="slider-header slider-header-custom">
                        <div class="slider-value-editable" contenteditable="true" data-slider-value="true">13</div>
                        <span class="slider-suffix">лет</span>
                      </div>
                      <div class="slider-track-container">
                        <div class="slider-track" data-slider-element="true"></div>
                      </div>
                    </div>
                    <input
                      class="slider-input-hidden"
                      type="hidden"
                      name="mortgage_term"
                      value="13"
                      data-slider-input="true" />
                  </div>
                </div>
              </div>
              <div class="b-grid-list__calc-item">
                <div class="b-grid-list__slider-group">
                  <label class="slider-label">Первоначальный взнос</label>
                  <div
                    class="slider-frame-wrapper"
                    data-slider-min="0"
                    data-slider-max="900000"
                    data-slider-start="25000"
                    data-slider-step="1"
                    data-slider-format="true"
                    data-slider-type="deposit">
                    <div class="slider-frame">
                      <div class="slider-header slider-header-custom">
                        <div class="slider-value-editable" contenteditable="true" data-slider-value="true">625 000</div>
                        <span class="slider-suffix"
                          >BYN | <span class="slider-percent" data-percent-value="true">15%</span></span
                        >
                      </div>
                      <div class="slider-track-container">
                        <div class="slider-track" data-slider-element="true"></div>
                      </div>
                    </div>
                    <input
                      class="slider-input-hidden"
                      type="hidden"
                      name="initial_deposit"
                      value="625000"
                      data-slider-input="true" />
                  </div>
                  <div class="slider-buttons">
                    <button class="slider-button" type="button" data-percent="20">20%</button>
                    <button class="slider-button" type="button" data-percent="30">30%</button>
                    <button class="slider-button" type="button" data-percent="40">40%</button>
                    <button class="slider-button" type="button" data-percent="50">50%</button>
                  </div>
                </div>
              </div>
              <a
                class="b-btn b-btn_lg b-btn_full b-btn_custom-1 b-btn-h-mob"
                href="#"
                data-calculate-payment="data-calculate-payment"
                >Рассчитать платеж</a
              ><a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-btn-h-mob im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма Записаться на экскурсию (квартира)">Записаться на консультацию</a
              >
              <div class="b-bottom-line"><a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-next-slide b-btn-h-desk" href="#">Выбрать банк<img class="b-btn__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation"></a>
              </div>
              <p class="b-grid-list__text-note b-grid-list__text-note_hidden">
                Расчёт является ориентировочным. Точные условия уточняйте у менеджера.
              </p>
            </div>
            <div class="b-grid-list__right"><a class="b-btn-back b-btn-h-desk" data-back-step="data-back-step"><img class="b-btn-back__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/><span class="b-btn-back__text">Назад</span></a>
              <div class="b-grid-list__block-title">Банк кредитования
              </div>
              <div class="b-grid-list__terms-list" data-show-more="4">
                @foreach($credits as $credit)
                <div class="b-radiobox b-terms-item-radio">
                  <input 
                  class="b-radiobox__input" 
                  type="radio" 
                  id="{{ $credit->id }}" 
                  name="radio" 
                  data-p1_percent="{{ $credit->p1_percent }}" 
                  data-p1_duration="{{ $credit->p1_duration }}" 
                  data-delay="{{ (int) ($credit->delay ?? 0) }}" 
                  data-p2_percent="{{ $credit->p2_percent }}" 
                  data-duration="{{ $credit->duration / 12 }}" 
                  data-payment_type="{{ $credit->is_annuity ? 'annuit' : ($credit->is_differentiated ? 'diff' : '') }}"
                  data-deposit="{{ $credit->deposit }}" {{ request()->get('credit', 0) == $credit->id ? 'checked' : '' }}
                  />
                  <label class="b-radiobox__label" for="{{ $credit->id }}">
                    <span class="b-terms-item">
                      <img class="b-terms-item__title" src="{{ $credit->bank->getMainImage()->getUrl('main') }}" alt="" role="presentation"/>
                      <span class="b-terms-item__info">
                        <span class="b-terms-item__info-text-wrap">
                          <p class="b-terms-item__label">Ставка
                          </p>
                          @if(!isset($credit->p2_percent)) 
                            <p class="b-terms-item__text">{{ $credit->p1_percent }}% - на весь срок кредитования
                          @else
                          <p class="b-terms-item__text">{{ $credit->p1_percent }}% - первые {{ $credit->p1_duration }} месяцев <br> {{ $credit->p2_percent }}% - остальной срок
                          @endif
                          </p></span><span class="b-terms-item__info-text-wrap">
                          <p class="b-terms-item__label">Срок кредита
                          </p>
                          
                          <p class="b-terms-item__text">{{ $credit->duration }} месяцев ({{ $credit->duration / 12 }} лет)
                          </p></span>
                          <span class="b-terms-item__info-text-wrap">
                            <p class="b-terms-item__label">Первоначальный взнос</p>
                            <p class="b-terms-item__text">{{ $credit->deposit }}%</p>
                          </span>
                          @if(isset($credit->delay))
                          <span class="b-terms-item__info-text-wrap">
                            <p class="b-terms-item__label">Отсрочка платежа</p>
                            <p class="b-terms-item__text">
                              @if($credit->delay != 0)
                              {{ $credit->delay }} месяцев
                              @else
                              нет
                              @endif
                            </p>
                          </span>
                          @endif
                      </span>
                    </span>
                  </label>
                </div>
                @endforeach
                <button class="show-more-btn" data-show-more-button>
                  <span>Смотреть все банки</span>
                  <img class="show-more-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation">
                </button>
              </div>
              <a class="b-btn b-btn_lg b-btn_full b-btn_brand b-personal-selection__btn b-next-slide b-btn-h-desk" href="#">
                Рассчитать платеж
                <img class="b-btn__btn__icon" src="/assets/index2024/img/arr-r.svg" alt="" role="presentation"/>
              </a>
            </div>
          </div>
          <div class="b-payments-date"><a class="b-btn-back b-btn-h-desk" data-back-step="data-back-step"><img class="b-btn-back__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/><span class="b-btn-back__text">Назад    </span></a>
            <div class="b-top-group"><span class="b-title-big-2 b-title-big-2_inner-item text-dust">График <span class="text-dark-gray">платежей</span></span>
            </div>
            <div class="b-table-scroll">
              <table class="payment-table">
                <thead>
                  <tr>
                    <th>Месяц выплаты</th>
                    <th>Остаток кредита на начало периода, BYN</th>
                    <th>Платеж по кредиту, BYN</th>
                    <th>Остаток кредита на конец периода, BYN</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
@endsection




@extends('index2024.layouts.layout', ['body_class' => 'p-investments'])

@section('content')
      <div class="l-container-fix-r">
        <nav class="b-breadcrumbs">
          <a class="b-breadcrumbs__item" href="/">Главная</a>
          <span class="b-breadcrumbs__item b-breadcrumbs__item_current">Инвестиции</span>
        </nav>
        <div class="b-investments__head"><span class="b-title-2 b-title-2_content-md text-dust-beige">Доходность в цифрах: <br> <span class="text-dust">Инвестиции <br> в Зеленую Гавань</span></span>
        </div>
        <p class="b-investments__text b-investments__text_darkgray b-investments__text_64-28 b-investments__text_text-24">Преумножить сбережения проще, чем кажется, – достаточно выбрать актив, который стабильно дорожает. Данные о стоимости квартир на вторичном рынке и реальном покупательском спросе.
        </p><a class="b-btn b-btn_lg b-btn_brand mb-120" href="/realty-search">Выбрать квартиру</a>
      </div>
      <section class="b-investments-calculation">
        <div class="l-container-fix-c"><span class="b-label-title b-label-title_white-brand b-label-title_text-green"><img class="b-label-title__icon" src="../img/ico-flower_green.svg" alt="" role="presentation"/><span>ДОХОДНОСТЬ ОТ КВАРТИРЫ</span></span>
          <div class="b-investments-calculation__title-wrap"><span class="b-title-2 b-title-2_content-md text-l-green">Расчет доходности <br> от квартиры <br> <span class="text-dark-green">в Зеленой Гавани</span></span>
          </div><span class="b-investments__text b-investments__text_dust b-investments__text_40-20">Посчитаем прибыль от недвижимости на примере.</span>
          <div class="b-info-blk">
            <div class="b-info-blk__top">
              <div class="b-info-blk__item"><span class="b-info-blk__value">66 934 $</span><span class="b-info-blk__label">Стоимость квартиры в 2023 году</span>
              </div>
              <div class="b-info-blk__item"><span class="b-info-blk__value">31 % </span><span class="b-info-blk__label">Рост стоимости квартиры за 2 года</span>
              </div>
              <div class="b-info-blk__item"><span class="b-info-blk__value">87 685 $</span><span class="b-info-blk__label">Продажа квартиры через 2 года</span>
              </div>
            </div>
            <div class="b-info-blk__middle"><span class="b-investments__text b-investments__text_lightgreen b-investments__text_28-20">За 2 года квартира подорожала на 20 751 $ </span>
            </div>
            <div class="b-info-blk__bottom"><span class="b-investments__text b-investments__text_white b-investments__text_16-8">Доход за продажу квартиры</span><span class="b-info-blk__value b-info-blk__value_white">20 751 $ </span>
            </div>
          </div>
        </div>
      </section>
      <section class="b-investments-graphs cut-line-top cut-line-top_left-to-right">
        <div class="l-container-fix-c"><span class="b-label-title b-label-title_white-brand"><img class="b-label-title__icon" src="../img/ico-flower.svg" alt="" role="presentation"/><span>ДОХОД В ЦИФРАХ</span></span>
          <div class="b-investments-graphs__title-wrap"><span class="b-title-2 b-title-2_content-md text-dust-beige">Динамика <br> <span class="text-dust">показателей</span></span>
          </div><span class="b-investments-graphs__subtitle">Ликвидность в цифрах</span>
          <p class="b-investments__text b-investments__text_40-20">Спрос на квартиры на вторичном рынке в Зеленой Гавани
          </p>
          <div class="b-line-graph" data-line-graph-container="data-line-graph-container" data-graph-data="{&quot;labels&quot;: [&quot;Q3 2023&quot;, &quot;Q4 2023&quot;, &quot;Q1 2024&quot;, &quot;Q2 2024&quot;, &quot;Q3 2024&quot;, &quot;Q4 2024&quot;, &quot;Q1 2025&quot;], &quot;values&quot;: [15, 28, 22, 35, 38, 40, 39], &quot;trendLineColor&quot;: &quot;#C1BFBE&quot;, &quot;trendLineWidth&quot;: 2, &quot;trendLineDash&quot;: [5, 5]}">
          </div><span class="b-investments-graphs__subtitle">Выше рынка</span>
          <p class="b-investments__text b-investments__text_40-20">Как растут в цене квартиры в проектах А-100 Девелопмент
          </p>
          <div class="b-graph-wrap">
            <div class="b-graph-wrap__labels">
              <div class="b-graph-wrap__label-wrap"><span class="b-graph-wrap__icon"></span><span class="b-graph-wrap__label">Цена, $</span>
              </div>
              <div class="b-graph-wrap__label-wrap">
                <svg class="graph-icon" width="48" height="9" viewBox="0 0 48 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="24" cy="4.5" r="4.5" fill="#8E9C74"></circle>
                  <path d="M0 4.5H48" stroke="#8E9C74" stroke-width="2"></path>
                </svg><span class="b-graph-wrap__label">Дистанция к рынку</span>
              </div>
            </div>
            <div class="b-combined-graph" data-combined-graph-container="data-combined-graph-container" data-combined-data="{&quot;labels&quot;: [&quot;2015&quot;, &quot;2016&quot;, &quot;2017&quot;, &quot;2018&quot;, &quot;2019&quot;, &quot;2020&quot;, &quot;2021&quot;, &quot;2022&quot;, &quot;2023&quot;, &quot;2024&quot;, &quot;2025&quot;, &quot;2026&quot;], &quot;lineValues&quot;: [-21, -10, 3, 8, 8, 1, 1, 3, 4, 7, 9, 21], &quot;barValues&quot;: [1239, 1165, 1187, 1263, 1338, 1372, 1378, 1339, 1454, 1505, 1699, 1878]}">
            </div>
          </div>
        </div>
      </section>

      <section class="b-investments-consultations">
        <div class="l-container-fix-c">
          <span class="b-label-title b-label-title_white-brand">
            <img class="b-label-title__icon" src="../img/ico-flower.svg" alt="" role="presentation"/>
            <span>консультации</span>
          </span>
          <div class="b-investments-consultations__title-wrap">
            <span class="b-title-2 b-title-2_content-md text-dust-beige">Есть вопросы? <br> 
            <span class="text-dust">Оставьте заявку</span></span>
            <span class="b-investments__text b-investments__text_text-16 b-investments__text_24-40">Заполните форму и выберите предпочтительный способ связи. <br> В ближайшее время с вами свяжется наш менеджер и ответит на все ваши вопросы.</span>
            <form class="b-form b-s-callback__form b-s-callback__form_full _form" action="{{ route('index.form', 'callback') }}" data-success_popup="success_request">
              <div class="b-form__grid">
                <div class="b-form__grid-col">
                  <input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
                </div>
                <div class="b-form__grid-col">
                  <input class="b-input" type="text" placeholder="Телефон" name="phone" data-mask="+375 (99) 999-99-99"/>
                </div>
              </div>
              <div class="b-form__btm">
                <button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand" type="submit">Отправить заявку
                </button>
                <p class="b-form__caption">Нажимая на кнопку, вы принимаете<br> <a href='/pages/usloviya-obrabotki'>условия обработки персональных данных</a> 
                </p>
              </div>
            </form>
          </div>
        </div>
      </section>
@endsection
@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
    @auth
        <section class="content-wrap content-wrap_pb">
            <div class="container">
                <h1 class="title">Кредитный калькулятор</h1>
                <div class="l-grid l-grid_calc">
                    <div class="l-grid__content">
                        <form class="form-credit">
                            <div class="brand-card l-grid__calc-card">
                                <span class="inner-title brand-card__title">Стоимость квартиры</span>
                                <div class="form-select">
                                    <input type="text" class="form-select__input" placeholder="Введите значение" />
                                    <div class="form-select__btns">
                                        <label class="check-btn form-select__btn" for="currency_byn">
                                            <input type="radio" class="check-btn__input" id="currency_byn" name="currency_type" checked data-sync-hide="currency_caption" >
                                            <div class="check-btn__btn uppercase">byn</div>
                                        </label>
                                        <label class="check-btn form-select__btn" for="currency_usd">
                                            <input type="radio" class="check-btn__input" id="currency_usd" name="currency_type" data-sync-vis="currency_caption">
                                            <div class="check-btn__btn uppercase">usd *</div>
                                        </label>
                                    </div>
                                </div>
                                <p class="text-brand" data-sync-target="currency_caption" style="display: none;">*По курсу Национального Банка Республики Беларусь на день оплаты</p>
                            </div>
                            <div class="brand-card l-grid__calc-card">
                                <span class="inner-title brand-card__title-mr-sm">Банк кредитования</span>
                                <div class="bank-list">
                                    <label class="bank-item" for="belinvest">
                                        <input type="radio" class="bank-item__input" name="bank" id="belinvest">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://zelgavan.by/assets/index/img/icon-percent.svg">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://zelgavan.by/assets/index/img/icon-time.svg">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://zelgavan.by/assets/index/img/icon-time.svg">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="bank-item" for="belgaz">
                                        <input type="radio" class="bank-item__input" name="bank" id="belgaz">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="bank-item" for="belarusbank">
                                        <input type="radio" class="bank-item__input" name="bank" id="belarusbank">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="bank-item" for="belveb">
                                        <input type="radio" class="bank-item__input" name="bank" id="belveb">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="bank-item" for="prior">
                                        <input type="radio" class="bank-item__input" name="bank" id="prior">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    <label class="bank-item" for="bta">
                                        <input type="text" class="bank-item__input" name="bank" id="bta">
                                        <div class="bank-item__card">
                                            <div class="bank-item__top">
                                                <img src="https://placehold.co/145x27" class="bank-item__img">
                                                <span class="bank-item__icon">
                                                    <img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
                                                </span>
                                            </div>
                                            <div class="bank-item__list">
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                                <div class="bank-item__list-item">
                                                    <img src="https://placehold.co/22x22">
                                                    <p class="bank-item__list-content"> <b>3.94%</b> ставка кредитования первые 12 месяцев</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="brand-card l-grid__calc-card">
                                <span class="inner-title brand-card__title">Срок кредитования</span>
                                <div class="bank-item__list-item brand-card__text-list">
                                    <img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
                                    <div>
                                        <p class="bank-item__list-content"> <b>1 год / 12 месяцев</b> минимальный срок кредитования</p>
                                        <p class="bank-item__list-content"> <b>10 лет / 120 месяцев</b> максимальный срок кредитования</p>
                                    </div>
                                </div>
                                <div class="form-select">
                                    <input type="text" class="form-select__input" placeholder="Введите значение"  />
                                    <div class="form-select__btns">
                                        <label class="check-btn form-select__btn" for="term_year">
                                            <input placeholder="Введите значение" type="radio" class="check-btn__input" id="term_year" name="credit_term" checked >
                                            <div class="check-btn__btn uppercase">Лет</div>
                                        </label>
                                        <label class="check-btn form-select__btn"  for="term_month">
                                            <input type="radio" class="check-btn__input" id="term_month" name="credit_term">
                                            <div class="check-btn__btn uppercase">Месяцев</div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="brand-card l-grid__calc-card">
                                <span class="inner-title brand-card__title">Первоначальный взнос</span>
                                <div class="bank-item__list-item brand-card__text-list">
                                    <img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
                                    <div>
                                        <p class="bank-item__list-content"> <b>20%</b> минимальный первоначальный взнос</p>
                                        <p class="bank-item__list-content"> <b>90%</b> максимальный первоначальный взнос</p>
                                    </div>
                                </div>
                                <div class="form-select">
                                    <input type="text" class="form-select__input" placeholder="Введите значение" />
                                    <div class="form-select__btns">
                                        <label class="check-btn form-select__btn" for="initial_percent">
                                            <input type="radio" class="check-btn__input" id="initial_percent" name="term_month" checked data-sync-hide="initial_caption">
                                            <div class="check-btn__btn uppercase">%</div>
                                        </label>
                                        <label class="check-btn form-select__btn"  for="initial_byn">
                                            <input type="radio" class="check-btn__input" id="initial_byn" name="term_month" data-sync-hide="initial_caption">
                                            <div class="check-btn__btn uppercase">BYN</div>
                                        </label>
                                        <label class="check-btn form-select__btn" for="initial_usd">
                                            <input type="radio" class="check-btn__input" id="initial_usd" name="term_month" data-sync-vis="initial_caption">
                                            <div class="check-btn__btn uppercase">USD*</div>
                                        </label>
                                    </div>
                                </div>
                                <p class="text-brand" data-sync-target="initial_caption" style="display: none;">*По курсу Национального Банка Республики Беларусь на день оплаты</p>
                            </div>
                            <div class="form-credit-bottom">
                                <p class="text-brand">*Информация носит пояснительный характер</p>
                                <button type="submit" class="btn-green form-credit-bottom__btn">Рассчитать платеж</button>
                            </div>
                        </form>
                        <div class="payment-schedule">
                            <div class="payment-schedule__top">
                                <div class="payment-schedule__top-l">
                                    <h3 class="uppercase">График платежей</h3>
                                    <p class="text-brand">*Информация носит пояснительный характер</p>
                                </div>
                                <div class="payment-schedule__top-r">
                                    <div class="form-select__btns">
                                        <label class="check-btn form-select__btn" for="payment_schedule_byn">
                                            <input data-tab-input-id="schedule_byn" type="radio" class="check-btn__input" id="payment_schedule_byn" name="payment_schedule" checked data-sync-hide="schedule_caption" >
                                            <div class="check-btn__btn uppercase">byn</div>
                                        </label>
                                        <label class="check-btn form-select__btn"  for="payment_schedule_usd">
                                            <input data-tab-input-id="schedule_usd" type="radio" class="check-btn__input" id="payment_schedule_usd" name="payment_schedule" data-sync-vis="schedule_caption">
                                            <div class="check-btn__btn uppercase">usd *</div>
                                        </label>
                                    </div>
                                    <p class="text-brand" data-sync-target="schedule_caption" style="display: none;">*По курсу Нацбанка</p>
                                </div>
                            </div>
                            <div class="tab-container">
                                <div class="tab-container__item js-act" data-tab-traget-id="schedule_byn">
                                    <div class="table-scroll">
                                        <table class="schedule-table">
                                            <tr>
                                                <th>Месяц</th>
                                                <th>Остаток кредита на начало периода, $</th>
                                                <th>Платеж по кредиту, $</th>
                                                <th>Остаток кредита на конец периода, $</th>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>1200</td>
                                                <td>80</td>
                                                <td>22 100</td>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>1200</td>
                                                <td>80</td>
                                                <td>22 100</td>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>1200</td>
                                                <td>80</td>
                                                <td>22 100</td>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>1200</td>
                                                <td>80</td>
                                                <td>22 100</td>
                                            </tr>
                                            <tr>
                                                <td>1</td>
                                                <td>1200</td>
                                                <td>80</td>
                                                <td>22 100</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="grid-double-btn">
                                        <a href="#" class="btn-green">Скачать рассчет</a>
                                        <a href="#" class="btn-green">Получить консультацию</a>
                                    </div>
                                </div>
                                <div class="tab-container__item" data-tab-traget-id="schedule_usd">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="l-grid__aside">
                        <div class="brand-card brand-card_gray-text brand-card_sticky">
                            <h3 class="brand-cart__title-3 uppercase">Ваш выбор</h3>
                            <p>Квартира №93, Ситихаус 3.4</p>
                            <p>Первый квартал "Зеленая гавань"</p>
                            <div class="dashed-sep"></div>
                            <p>60 000 BYN, Белинвестбанк</p>
                            <p>20% - первоначальный взнос</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endauth
@endsection



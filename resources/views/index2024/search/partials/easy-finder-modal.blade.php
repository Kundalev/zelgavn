{{-- "Простой подбор" (Easy Finder). Rendered only when config('easy_finder.enabled') is true, see search/index.blade.php. --}}
@php
    $efRates = $easyFinder['rates'];
    $efPrice = [];
    foreach (['byn', 'usd', 'rub'] as $efCurrency) {
        $efPrice[$efCurrency] = [
            'min' => (int) floor($easyFinder['price_usd']['min'] * $efRates[$efCurrency]),
            'max' => (int) ceil($easyFinder['price_usd']['max'] * $efRates[$efCurrency]),
        ];
    }
    $efConfig = [
        'searchUrl' => route('index.realty.search.index'),
        'rates' => $efRates,
        'price' => $efPrice,
        'square' => $easyFinder['square'],
        'bedroomsToRooms' => $easyFinder['bedrooms_to_rooms'],
    ];
    $efCheck = '<span class="ef-option__mark ef-option__mark_check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 6.2 4.9 8.6 9.5 3.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
    $efRadio = '<span class="ef-option__mark ef-option__mark_radio" aria-hidden="true"></span>';
@endphp
<div class="ef-modal" id="easy-finder-modal" hidden data-easy-finder data-config="{{ json_encode($efConfig) }}">
    <div class="ef-modal__backdrop" data-ef-close></div>
    <div class="ef-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="ef-modal-title" tabindex="-1">
        <div class="ef-modal__header">
            <span class="ef-modal__title" id="ef-modal-title">Простой подбор</span>
            <button class="ef-modal__close" type="button" aria-label="Закрыть" data-ef-close>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </button>
        </div>
        <form class="ef-modal__body" action="{{ route('index.realty.search.index') }}" method="GET" data-ef-form novalidate>
            <div class="ef-progress">
                <div class="ef-progress__track" aria-hidden="true">
                    @for($i = 1; $i <= 7; $i++)
                        <span class="ef-progress__dot" data-ef-dot="{{ $i }}"></span>
                        @if($i < 7)<span class="ef-progress__line" data-ef-line="{{ $i }}"></span>@endif
                    @endfor
                </div>
                <div class="ef-progress__label" aria-live="polite"><span data-ef-current>1</span> из 7</div>
            </div>

            <div class="ef-steps">
                <div class="ef-step" data-ef-step="1" role="group" aria-labelledby="ef-q1">
                    <p class="ef-step__question" id="ef-q1">Сколько спален должно быть в вашей новой квартире?</p>
                    <div class="ef-options">
                        @foreach([1 => 'Одна спальня', 2 => 'Две спальни', 3 => 'Три спальни', 4 => 'Четыре спальни'] as $efValue => $efLabel)
                            <label class="ef-option">
                                <input class="ef-option__input" type="checkbox" name="ef_bedrooms" value="{{ $efValue }}">
                                <span class="ef-option__label">{{ $efLabel }}</span>
                                {!! $efCheck !!}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="ef-step" data-ef-step="2" role="group" aria-labelledby="ef-q2" hidden>
                    <p class="ef-step__question" id="ef-q2">Какие кварталы рассматриваете?</p>
                    <div class="ef-options">
                        @foreach($easyFinder['quarters'] as $efQuarter)
                            <label class="ef-option ef-option_media">
                                <input class="ef-option__input" type="checkbox" name="ef_quarters" value="{{ $efQuarter['id'] }}">
                                @if($efQuarter['image'])
                                    <img class="ef-option__img" src="{{ $efQuarter['image'] }}" alt="" width="36" height="36" loading="lazy" decoding="async">
                                @else
                                    <span class="ef-option__img" aria-hidden="true"></span>
                                @endif
                                <span class="ef-option__label">{{ $efQuarter['title'] }}</span>
                                {!! $efCheck !!}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Step 3: Да (1) / Нет (0) go to the URL as finishing=with|without - the flat's «Отделка», not
                     «Строительство завершено»; see 'finishing_none_titles' in config/easy_finder.php. --}}
                <div class="ef-step" data-ef-step="3" role="radiogroup" aria-labelledby="ef-q3" hidden>
                    <p class="ef-step__question" id="ef-q3">В вашей квартире должна быть отделка от застройщика?</p>
                    <div class="ef-options">
                        @foreach(['1' => 'Да', '0' => 'Нет'] as $efValue => $efLabel)
                            <label class="ef-option">
                                <input class="ef-option__input" type="radio" name="ef_finished" value="{{ $efValue }}">
                                <span class="ef-option__label">{{ $efLabel }}</span>
                                {!! $efRadio !!}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="ef-step" data-ef-step="4" role="group" aria-labelledby="ef-q4" hidden>
                    <p class="ef-step__question" id="ef-q4">На какой бюджет рассчитываете?</p>
                    <div class="ef-currency" role="radiogroup" aria-label="Валюта">
                        <label class="ef-currency__tab">
                            <input class="ef-currency__input" type="radio" name="ef_currency" value="byn" checked>
                            <span class="ef-currency__text"><svg width="10" height="12" viewBox="0 0 10 12" fill="none" aria-hidden="true"><path d="M9.99989 8.46962C9.99989 6.5207 8.26007 4.94086 6.11379 4.94086H3.12296V1.33333H8.62439V0H1.7483V7.7957H-0.0012207V9.13172H1.7483V12H3.12186L6.11406 11.9981C8.25896 11.9981 9.99878 10.4183 9.99878 8.46962H9.99989ZM3.1238 7.79489V6.27231C4.11889 6.27231 5.12979 6.27419 6.11462 6.27419C7.50093 6.27419 8.6255 7.25726 8.6255 8.46962C8.6255 9.68199 7.50148 10.6651 6.11462 10.6659H3.1238V9.13091H6.24854V7.79489H3.1238Z" fill="currentColor"/></svg>BYN</span>
                        </label>
                        <label class="ef-currency__tab">
                            <input class="ef-currency__input" type="radio" name="ef_currency" value="usd">
                            <span class="ef-currency__text"><span class="ef-currency__sign" aria-hidden="true">$</span>USD</span>
                        </label>
                        <label class="ef-currency__tab">
                            <input class="ef-currency__input" type="radio" name="ef_currency" value="rub">
                            <span class="ef-currency__text"><span class="ef-currency__sign" aria-hidden="true">₽</span>RUB</span>
                        </label>
                    </div>
                    <p class="ef-field-label" id="ef-price-label">Стоимость квартиры</p>
                    <div class="ef-range" data-ef-range="price" role="group" aria-labelledby="ef-price-label">
                        <div class="ef-range__fields">
                            <label class="ef-range__field"><span class="ef-range__prefix">от</span><input class="ef-range__input" type="text" inputmode="numeric" autocomplete="off" data-ef-range-input="min" aria-label="Стоимость от"></label>
                            <span class="ef-range__dash" aria-hidden="true"></span>
                            <label class="ef-range__field"><span class="ef-range__prefix">до</span><input class="ef-range__input" type="text" inputmode="numeric" autocomplete="off" data-ef-range-input="max" aria-label="Стоимость до"></label>
                        </div>
                        <div class="ef-range__track">
                            <span class="ef-range__fill" data-ef-range-fill></span>
                            <input class="ef-range__thumb" type="range" data-ef-range-thumb="min" aria-label="Стоимость от" tabindex="-1">
                            <input class="ef-range__thumb" type="range" data-ef-range-thumb="max" aria-label="Стоимость до" tabindex="-1">
                        </div>
                    </div>
                </div>

                <div class="ef-step" data-ef-step="5" role="group" aria-labelledby="ef-q5" hidden>
                    <p class="ef-step__question" id="ef-q5">Какая площадь должна быть у квартиры?</p>
                    <p class="ef-field-label" id="ef-square-label">Площадь, м²</p>
                    <div class="ef-range" data-ef-range="square" role="group" aria-labelledby="ef-square-label">
                        <div class="ef-range__fields">
                            <label class="ef-range__field"><span class="ef-range__prefix">от</span><input class="ef-range__input" type="text" inputmode="numeric" autocomplete="off" data-ef-range-input="min" aria-label="Площадь от"></label>
                            <span class="ef-range__dash" aria-hidden="true"></span>
                            <label class="ef-range__field"><span class="ef-range__prefix">до</span><input class="ef-range__input" type="text" inputmode="numeric" autocomplete="off" data-ef-range-input="max" aria-label="Площадь до"></label>
                        </div>
                        <div class="ef-range__track">
                            <span class="ef-range__fill" data-ef-range-fill></span>
                            <input class="ef-range__thumb" type="range" data-ef-range-thumb="min" aria-label="Площадь от" tabindex="-1">
                            <input class="ef-range__thumb" type="range" data-ef-range-thumb="max" aria-label="Площадь до" tabindex="-1">
                        </div>
                    </div>
                </div>

                {{-- Step 6 narrows the search: its answer goes to the URL as move=soon|this_year|no_rush, see 'move' in
                     config/easy_finder.php. Step 7 is kept only in the browser: it does not narrow the search (ТЗ 2.4). --}}
                <div class="ef-step" data-ef-step="6" role="radiogroup" aria-labelledby="ef-q6" hidden>
                    <p class="ef-step__question" id="ef-q6">Когда хотите переехать?</p>
                    <div class="ef-options">
                        @foreach(['soon' => 'В ближайшее время', 'this_year' => 'В этом году', 'no_rush' => 'Не тороплюсь'] as $efValue => $efLabel)
                            <label class="ef-option">
                                <input class="ef-option__input" type="radio" name="ef_move" value="{{ $efValue }}">
                                <span class="ef-option__label">{{ $efLabel }}</span>
                                {!! $efRadio !!}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="ef-step" data-ef-step="7" role="radiogroup" aria-labelledby="ef-q7" hidden>
                    <p class="ef-step__question" id="ef-q7">Как планируете покупать квартиру?</p>
                    <div class="ef-options">
                        @foreach(['installment' => 'Рассрочка', 'full' => '100% оплата', 'credit' => 'Кредитные средства'] as $efValue => $efLabel)
                            <label class="ef-option">
                                <input class="ef-option__input" type="radio" name="ef_purchase" value="{{ $efValue }}">
                                <span class="ef-option__label">{{ $efLabel }}</span>
                                {!! $efRadio !!}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Counter «Подходит N квартир» (easy-finder.js, /realty-search?ef_count=1): below the answers, above the
                 buttons, in the modal's existing muted text style; empty (one blank line) until the count comes. --}}
            <div class="ef-progress__label" data-ef-counter aria-live="polite">&nbsp;</div>

            <div class="ef-modal__footer">
                <button class="ef-btn ef-btn_back" type="button" data-ef-back>Назад</button>
                <button class="ef-btn ef-btn_next" type="submit" data-ef-next>Продолжить</button>
            </div>
        </form>
    </div>
</div>

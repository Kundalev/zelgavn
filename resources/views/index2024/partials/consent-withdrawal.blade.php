@php($withdrawalReady = app(\App\Services\ConsentWithdrawalMailer::class)->ready())
@push('styles')
<link rel="stylesheet" href="/assets/index2024/css/consent-withdrawal.css?v=20261124-smtp1">
@endpush
@push('scripts')
<script src="/assets/index2024/js/consent-withdrawal.js?v=20261124-smtp1" defer></script>
@endpush
<section class="pd-withdraw-entry l-container-fix-r" id="withdraw-consent" aria-labelledby="pd-withdraw-entry-title">
    <h2 class="pd-withdraw-entry__title text-dark-gray" id="pd-withdraw-entry-title">Отзыв согласия на обработку персональных данных</h2>
    <p>Вы можете отозвать ранее предоставленное согласие по выбранной цели. Для управления файлами cookie используйте отдельную настройку cookie внизу сайта.</p>
    <button class="b-btn b-btn_lg b-btn_brand pd-withdraw-entry__button" type="button" data-pd-withdraw-open hidden>Отозвать согласие</button>
    <p class="pd-withdraw-entry__alternative">Также можно направить отзыв на <a href="mailto:dpo@a-100.by">dpo@a-100.by</a>.</p>
</section>
<dialog class="pd-withdraw ym-hide-content" id="pd-withdraw-dialog" aria-labelledby="pd-withdraw-title" aria-describedby="pd-withdraw-intro">
    <div class="pd-withdraw__sheet">
        <button class="pd-withdraw__close" type="button" data-pd-withdraw-close aria-label="Закрыть форму отзыва согласия"><span aria-hidden="true">×</span></button>
        <h2 class="pd-withdraw__title text-dark-gray" id="pd-withdraw-title">Отзыв согласия на обработку персональных данных</h2>
        <p class="pd-withdraw__intro" id="pd-withdraw-intro">Укажите цель, для которой хотите отозвать ранее предоставленное согласие, и данные, по которым можно найти ваше обращение.</p>
        <div class="pd-withdraw__unavailable" id="pd-withdraw-unavailable" role="status" aria-live="polite" aria-atomic="true" tabindex="-1" @if($withdrawalReady) hidden @endif>@unless($withdrawalReady)Отправка через форму временно недоступна. Вы можете направить отзыв согласия на <a href="mailto:dpo@a-100.by">dpo@a-100.by</a>, указав имя, телефон и цель обработки.@endunless</div>
        <form class="pd-withdraw__form ym-disable-submit ym-hide-content" method="post" enctype="application/x-www-form-urlencoded" action="/personal-data/withdraw-consent" data-pd-withdraw-form data-delivery-enabled="{{ $withdrawalReady ? '1' : '0' }}">
            @csrf
            <div class="pd-withdraw__trap" aria-hidden="true"><label>Оставьте это поле пустым<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
            <div class="pd-withdraw__grid">
                <div class="pd-withdraw__purpose">
                    <label class="pd-withdraw__label" for="pd-withdraw-purpose">Цель обработки персональных данных <span aria-hidden="true">*</span></label>
                    <select class="pd-withdraw__input pd-withdraw__select" id="pd-withdraw-purpose" name="pd_purpose" required autofocus>
                        <option value="" disabled selected>Выберите цель обработки</option>
                        @foreach(\App\Support\ConsentWithdrawalPurposes::ALL as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="pd-withdraw__contacts">
                    <label class="pd-withdraw__label" for="pd-withdraw-name">Имя <span aria-hidden="true">*</span></label>
                    <input class="pd-withdraw__input ym-disable-keys" id="pd-withdraw-name" name="pd_name" type="text" autocomplete="given-name" maxlength="100" placeholder="Ваше имя" required>
                    <label class="pd-withdraw__label pd-withdraw__phone-label" for="pd-withdraw-phone">Телефон <span aria-hidden="true">*</span></label>
                    <input class="pd-withdraw__input ym-disable-keys" id="pd-withdraw-phone" name="pd_phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="32" placeholder="+375 (__) ___-__-__" required>
                </div>
            </div>
            <label class="pd-withdraw__label" for="pd-withdraw-requirements">Изложите суть ваших требований</label>
            <textarea class="pd-withdraw__input pd-withdraw__textarea ym-disable-keys" id="pd-withdraw-requirements" name="pd_requirements" rows="4" maxlength="3000" placeholder="Уточните, какое согласие вы хотите отозвать"></textarea>
            <p class="pd-withdraw__privacy-note">Не указывайте паспортные данные и другие сведения, не относящиеся к отзыву согласия. При необходимости можно написать на <a href="mailto:dpo@a-100.by">dpo@a-100.by</a>.</p>
            <button class="b-btn b-btn_lg b-btn_brand pd-withdraw__submit" id="pd-withdraw-submit" type="submit" @unless($withdrawalReady) disabled @endunless aria-describedby="pd-withdraw-unavailable">Отправить отзыв согласия</button>
        </form>
    </div>
</dialog>

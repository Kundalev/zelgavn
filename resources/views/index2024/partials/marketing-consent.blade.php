<template id="zg-marketing-consent-template">
    <div class="zg-marketing-consent">
        <p class="zg-marketing-consent__privacy">Данные из формы используются для ответа на вашу заявку. Подробнее — в <a href="{{ \App\Support\MarketingConsent::TERMS_URL }}" target="_blank" rel="noopener">условиях обработки персональных данных</a>.</p>
        <fieldset class="zg-marketing-consent__fieldset">
            <legend class="zg-marketing-consent__legend">Новости и специальные предложения</legend>
            <p class="zg-marketing-consent__text">{{ \App\Support\MarketingConsent::TEXT }}</p>
            <div class="zg-marketing-consent__channels">
                @foreach([
                    'sms' => 'получение информационно - рекламных сообщений по СМС',
                    'viber' => 'получение информационно - рекламных сообщений по Viber',
                    'calls' => 'получение информационно - рекламных сообщений посредством телефонного звонка',
                ] as $value => $label)
                    <label class="zg-marketing-consent__option">
                        <input type="checkbox" name="marketing_channels[]" value="{{ $value }}">
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <input type="hidden" name="marketing_consent_version" value="{{ \App\Support\MarketingConsent::VERSION }}">
    </div>
</template>
<script src="{{ timed_asset('/assets/index2024/js/marketing-consent.js') }}" defer></script>

@php
    $snapshot = $requestModel->marketing_consent;
    $channels = \App\Support\MarketingConsent::channels($snapshot);
@endphp
<p class="mb-1">{{ \App\Support\MarketingConsent::summary($snapshot) }}</p>
@if(!($compact ?? false) && $channels !== null)
    <ul>
        @foreach(\App\Support\MarketingConsent::CHANNELS as $key => $label)
            <li><b>{{ $label }}:</b> {{ $channels[$key] ? 'Предоставлено при этой заявке' : 'Не предоставлено при этой заявке' }}</li>
        @endforeach
    </ul>
    <p class="mb-1">Зафиксировано (UTC): {{ $snapshot['recorded_at'] }}</p>
    <p class="mb-1">Версия: {{ $snapshot['version'] }}</p>
    <p class="text-muted">Отметки относятся к этой заявке и не означают отзыв согласий, выданных ранее.</p>
@endif

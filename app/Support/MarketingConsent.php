<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class MarketingConsent
{
    public const VERSION = '2026-11-24-v1';
    public const TERMS_URL = '/pages/usloviya-obrabotki';
    public const TEXT = 'Я согласен(на) на обработку персональных данных для получения информационно-рекламных сообщений выбранными способами на условиях обработки персональных данных.';
    public const CHANNELS = ['calls' => 'Телефонные звонки', 'sms' => 'SMS', 'viber' => 'Viber'];

    public static function capture(Request $request): ?array
    {
        $payload = $request->isJson() ? $request->json()->all() : $request->request->all();
        $values = Validator::make([
            'marketing_consent_version' => $payload['marketing_consent_version'] ?? null,
            'marketing_channels' => $payload['marketing_channels'] ?? [],
        ], [
            'marketing_consent_version' => ['nullable', 'string', 'max:100'],
            'marketing_channels' => ['present', 'array', 'list', 'max:3'],
            'marketing_channels.*' => ['string', 'distinct', Rule::in(array_keys(self::CHANNELS))],
        ], [
            'marketing_channels.*' => 'Проверьте выбранные способы получения рекламы.',
        ])->validate();

        $selected = $values['marketing_channels'];
        if (($values['marketing_consent_version'] ?? null) !== self::VERSION) {
            if (!$selected) return null;
            throw ValidationException::withMessages([
                'marketing_channels' => 'Обновите страницу и заново выберите способы получения рекламы.',
            ]);
        }

        $channels = [];
        foreach (self::CHANNELS as $key => $label) $channels[$key] = in_array($key, $selected, true);
        return [
            'version' => self::VERSION,
            'recorded_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'terms_url' => self::TERMS_URL,
            'text' => self::TEXT,
            'text_sha256' => hash('sha256', self::TEXT),
            'channel_labels' => self::CHANNELS,
            'channels' => $channels,
        ];
    }

    public static function channels(mixed $snapshot): ?array
    {
        if (!is_array($snapshot)
            || !is_string($snapshot['version'] ?? null)
            || !is_string($snapshot['recorded_at'] ?? null)
            || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}Z$/', $snapshot['recorded_at'])
            || !is_string($snapshot['text'] ?? null)
            || !is_string($snapshot['text_sha256'] ?? null)
            || !hash_equals(hash('sha256', $snapshot['text']), $snapshot['text_sha256'])
            || !is_array($snapshot['channels'] ?? null)
        ) return null;
        $channels = $snapshot['channels'];
        if (count($channels) !== count(self::CHANNELS)) return null;
        $normalized = [];
        foreach (self::CHANNELS as $key => $label) {
            if (!array_key_exists($key, $channels) || !is_bool($channels[$key])) return null;
            $normalized[$key] = $channels[$key];
        }
        return $normalized;
    }

    public static function summary(mixed $snapshot): string
    {
        $channels = self::channels($snapshot);
        if ($channels === null) return 'Не зафиксировано';
        $labels = [];
        foreach ($channels as $key => $granted) if ($granted) $labels[] = self::CHANNELS[$key];
        return $labels
            ? 'Разрешено при этой заявке: '.implode(', ', $labels)
            : 'При этой заявке новое согласие на рекламу не предоставлено';
    }
}

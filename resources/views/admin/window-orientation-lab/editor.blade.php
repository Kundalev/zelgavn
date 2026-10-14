@extends('admin.layouts.main')

@push('title', 'Ориентация окон — ' . $floor->title)

@section('content')
    <div
        class="wol-root wol-editor"
        data-window-orientation-editor
        data-house-id="{{ $house->id }}"
        data-floor-id="{{ $floor->id }}"
        data-geometry-url="{{ route('admin.window-orientation-lab.floors.geometry', compact('house', 'floor')) }}"
        data-marks-url="{{ route('admin.window-orientation-lab.floors.marks.store', compact('house', 'floor')) }}"
        data-calculate-url="{{ route('admin.window-orientation-lab.floors.calculate', compact('house', 'floor')) }}"
        data-reset-url="{{ route('admin.window-orientation-lab.floors.reset', compact('house', 'floor')) }}"
    >
        <div class="wol-breadcrumbs">
            <a class="btn btn-secondary" href="{{ route('admin.hous-types.edit', $house) }}?tab={{ str_slug('Ориентация окон — TEST') }}">← Вернуться к дому</a>
            <span>{{ $house->title }} / {{ $floor->title }}</span>
        </div>

        <div class="wol-heading">
            <div>
                <div class="wol-kicker">Рабочая схема этажа</div>
                <h1 class="wol-title">{{ $floor->title }}</h1>
                <p class="wol-lead">Отметьте наружные стены, на которых есть окна. Разметка будет применена ко всем этажам с одинаковой типовой схемой.</p>
                <p class="wol-lead" data-wol-layout-group>Определяю этажи с одинаковой типовой схемой…</p>
            </div>
            <div class="wol-editor__actions">
                <button type="button" class="btn btn-primary" data-wol-save-marks>Сохранить черновик</button>
                <button type="button" class="btn btn-success" data-wol-save-layout>Сохранить макет</button>
            </div>
        </div>

        <div class="wol-status" data-wol-status aria-live="polite">Загрузка геометрии этажа…</div>

        <div class="wol-editor__grid">
            <section class="wol-panel wol-editor__canvas-panel" aria-label="Схема этажа">
                <div class="wol-editor__toolbar wol-debug">
                    <label><input type="checkbox" data-wol-debug="internal"> Показать все стены</label>
                    <label><input type="checkbox" data-wol-debug="numbers"> Номера сегментов</label>
                    <label><input type="checkbox" data-wol-debug="normals"> Нормали</label>
                    <label><input type="checkbox" data-wol-debug="bbox"> BBox</label>
                    <label><input type="checkbox" data-wol-debug="points"> Точки полигонов</label>
                </div>
                <div class="wol-editor__viewport">
                    <svg class="wol-editor__svg" data-wol-svg role="img" aria-label="Интерактивная схема квартир этажа"></svg>
                </div>
            </section>

            <aside class="wol-editor__sidebar">
                <section class="wol-panel wol-diagnostics">
                    <h3>Диагностика</h3>
                    <pre data-wol-diagnostics>Наведите курсор на стену или квартиру.</pre>
                </section>
                <section class="wol-panel wol-results">
                    <h3>Результаты</h3>
                    <div class="wol-results__table" data-wol-results>Расчёт ещё не выполнялся.</div>
                </section>
                <section class="wol-panel wol-reset">
                    <h3>Сброс типовой схемы</h3>
                    <label class="wol-reset-confirm"><input type="checkbox" data-wol-reset-confirm> Я понимаю, что будут удалены только экспериментальные отметки и результаты всех этажей с одинаковой типовой схемой.</label>
                    <button type="button" class="btn btn-danger" data-wol-reset disabled>Сбросить экспериментальные данные</button>
                </section>
            </aside>
        </div>
    </div>
@endsection

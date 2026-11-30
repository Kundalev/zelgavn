@extends('admin.layouts.main')

@push('title', 'Окна: ' . $house->title . ', ' . ($floor->title ?: $floor->slug))

@php
    // Preserve the originating house tab; do not alter any saved plan or window data.
    $returnToWindowsV2 = request()->query('from') === 'windows-v2';
    $returnTabTitle = $returnToWindowsV2 ? 'Окна 2.0 — TEST' : 'Окна';
@endphp

@if($returnToWindowsV2)
    @push('styles')
        <link rel="stylesheet" href="{{ timed_asset('/assets/admin/css/windows-v2-polish.css') }}">
    @endpush
@endif

@section('content')
    <div class="card windows-review" data-windows-review
         @if($returnToWindowsV2) data-wr-v2 @endif
         data-base-url="{{ url('/admin/windows/floors/' . $floor->id) }}">
        <style>
            .windows-review .wr-bar { display: flex; flex-wrap: wrap; gap: 10px 18px; align-items: center; }
            /* A short, scrollable viewport; zoom only enlarges the SVG inside it. */
            .windows-review .wr-canvas { position: relative; background: #fff; border: 1px solid #e0e5ec; border-radius: 4px; overflow: auto; min-height: 220px; }
            .windows-review .wr-canvas svg { display: block; width: auto; height: auto; max-width: none; max-height: none; margin: 0 auto; cursor: crosshair; user-select: none; }
            /* Do not change the pre-existing editor when it is opened from the original "Окна" tab. */
            .windows-review:not([data-wr-v2]) .wr-canvas { overflow: hidden; min-height: 0; }
            .windows-review:not([data-wr-v2]) .wr-canvas svg { width: 100%; height: auto; max-width: 100%; }
            .windows-review .wr-win { cursor: pointer; }
            .windows-review .wr-win:hover .wr-seg { stroke-width: 12; }
            .windows-review .wr-menu { position: absolute; z-index: 5; background: #fff; border: 1px solid #c8d0da; border-radius: 4px; box-shadow: 0 4px 14px rgba(0,0,0,.15); padding: 8px; display: none; }
            .windows-review .wr-menu .btn { margin: 2px; }
            .windows-review .wr-legend span { display: inline-block; margin-right: 12px; white-space: nowrap; }
            .windows-review .wr-legend i { display: inline-block; width: 12px; height: 12px; border-radius: 2px; margin-right: 4px; vertical-align: -1px; }
            .windows-review .wr-msg { min-height: 1.5em; }
            .windows-review .wr-flats { font-size: 13px; }
            .windows-review .wr-zoom { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
            .windows-review .wr-zoom-value { min-width: 45px; text-align: center; font-size: 13px; }
            .windows-review .wr-confirm { display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; }
            .windows-review .wr-confirm .badge { font-size: 12px; padding: 7px 10px; }
            .windows-review [data-wr-save-review]:disabled { opacity: 0.65; }
        </style>
        <div class="card-header">
            <h3 class="card-title">Окна этажа: {{ $house->title }}, {{ $floor->title ?: $floor->slug }}</h3>
        </div>
        <div class="card-body">
            <div class="wr-bar mb-3">
                <a href="{{ route('admin.hous-types.edit', $house) }}?tab={{ str_slug($returnTabTitle) }}">← Дом: вкладка «{{ $returnTabTitle }}»</a>
                <select class="form-control form-control-sm" style="width: auto" onchange="if (this.value) location.href = this.value">
                    @foreach($siblings as $s)
                        <option value="{{ route('admin.windows.floor', ['floor' => $s->id]) }}{{ $returnToWindowsV2 ? '?from=windows-v2' : '' }}" @selected($s->id === $floor->id)>Подъезд {{ $s->entrance_number }}: {{ $s->title ?: $s->slug }}</option>
                    @endforeach
                </select>
                <label class="m-0">Ширина нового окна
                    <select class="form-control form-control-sm d-inline-block" style="width: auto" data-wr-width>
                        <option value="0.9">0,9 м</option>
                        <option value="1.2" selected>1,2 м</option>
                        <option value="1.5">1,5 м</option>
                        <option value="2.0">2,0 м</option>
                        <option value="3.0">3,0 м</option>
                    </select>
                </label>
                @if($returnToWindowsV2)
                    <div class="wr-confirm" aria-label="Подтверждение проверки плана">
                        <span data-wr-review-badge class="badge badge-warning" role="status">Не проверено</span>
                        <button type="button" class="btn btn-success btn-sm" data-wr-save-review>Сохранить проверку</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-wr-unreview style="display:none">Снять подтверждение</button>
                    </div>
                    @if(!empty($layoutGroup['canSync']))
                        <div class="wr-layout-group" data-wr-layout-group
                             data-wr-fingerprint="{{ $layoutGroup['_members'][0]['geometry']['layoutFingerprint'] ?? '' }}"
                             style="width:100%;padding:12px;border:1px solid #d6dfe7;border-radius:4px;background:#f5f8fb">
                            <strong>Один шаблон — {{ count($layoutGroup['_members']) }} этажей</strong>
                            <p class="mb-2 small">Одинаковая геометрия квартир определена автоматически. Проверьте окна <strong>на этом этаже</strong>, затем один раз нажмите <strong>«Подтвердить шаблон для всей группы»</strong> — его окна и зелёный статус станут общими для перечисленных этажей:</p>
                            <div class="mb-2 small">
                                @foreach($layoutGroup['_members'] as $member)
                                    <span class="badge badge-light mr-1 mb-1" style="font-size:12px">Подъезд {{ $member['entrance'] }}, этаж {{ $member['floor'] }}{{ $member['id'] === $floor->id ? ' (шаблон)' : '' }}</span>
                                @endforeach
                            </div>
                            <p class="mb-0 text-muted small"><strong>Важно:</strong> если на других этажах были другие автоматически найденные или вручную добавленные окна, они будут заменены <strong>проверенной разметкой этого шаблона</strong>. Перед изменением система сохраняет полную приватную резервную копию разметки группы. Если реальные окна на этажах различаются, такой шаблон подтверждать нельзя.</p>
                        </div>
                    @endif
                    {{-- Legacy JS expects the checkbox; keep it hidden, not as a second action. --}}
                    <input type="checkbox" data-wr-reviewed hidden>
                @else
                    <label class="custom-control custom-checkbox m-0">
                        <input type="checkbox" class="custom-control-input" data-wr-reviewed>
                        <span class="custom-control-label">План проверен</span>
                    </label>
                @endif
                <button type="button" class="btn btn-outline-secondary btn-sm" data-wr-compute>Найти окна</button>
                <button type="button" class="btn btn-outline-danger btn-sm" data-wr-compute data-force="1">Найти заново (сбросит правки этого плана)</button>
            </div>
            @if($returnToWindowsV2)
                <p class="text-muted small mb-2">Правки окон сохраняются сразу после каждого действия. Когда закончите проверять весь план, нажмите <strong>«Сохранить проверку»</strong> — только тогда появится зелёный статус. Отметка относится только к файлу текущего плана. Если планировка повторяется, одно подтверждение переносит разметку сразу на всю геометрическую группу.</p>
            @endif
            <div class="wr-msg mb-2 text-muted" data-wr-status role="status" aria-live="polite"></div>
            @if($returnToWindowsV2)
            <div class="wr-zoom mb-2" aria-label="Масштаб плана этажа">
                <span class="text-muted small">Масштаб:</span>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-wr-zoom-out aria-label="Уменьшить">−</button>
                <span data-wr-zoom-value class="wr-zoom-value">100%</span>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-wr-zoom-in aria-label="Увеличить">+</button>
                <button type="button" class="btn btn-outline-primary btn-sm" data-wr-zoom-fit>Вписать в экран</button>
                <span class="text-muted small">По умолчанию весь план виден целиком; при увеличении можно прокручивать.</span>
            </div>
            @endif
            <div class="wr-canvas" data-wr-canvas>
                <div class="wr-menu" data-wr-menu>
                    <div class="mb-1" data-wr-menu-title></div>
                    <button type="button" class="btn btn-sm btn-secondary" data-wr-flip>Развернуть наружу</button>
                    <button type="button" class="btn btn-sm btn-danger" data-wr-remove>Это не окно - убрать</button>
                    <button type="button" class="btn btn-sm btn-link" data-wr-close>Закрыть</button>
                </div>
            </div>
            <div class="wr-legend text-muted mt-2" data-wr-legend></div>
            <p class="text-muted mt-3 mb-1">
                Стрелка выходит из окна наружу; цвет и подпись - сторона света. Щелчок по стрелке - развернуть или убрать.
                Пропущено окно - щёлкните по стене квартиры там, где оно есть: появится окно выбранной ширины.
                Правка действует на все этажи с этой же картинкой плана.
                <strong>Перед сохранением проверки проверьте выходы на террасы и остеклённые двери:</strong>
                автоматический поиск может пропустить их. Не добавляйте в качестве окна само открытое ограждение террасы — это отдельный тип обзора.
            </p>
            <div class="wr-flats mt-3" data-wr-flats></div>
        </div>
        <script type="application/json" data-wr-payload>{!! json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    </div>
@endsection

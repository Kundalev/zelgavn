{{-- W-13: the north of the house, what lies beyond each side of its entrances, the windows of its floors --}}
@php
    $windowsService = app(\App\Services\Windows\WindowService::class);
    $windowsSettings = $windowsService->settings($model);
    $windowsFloors = $windowsService->houseOverview($model);
    $windowsEntrances = collect($windowsFloors)->pluck('entrance')->unique()->sort()->values();
    $windowsPreview = collect($windowsFloors)->firstWhere('image', '!=', null);
    $windowsStates = ['none' => ['не посчитан', 'secondary'], 'auto' => ['найдено автоматически', 'info'], 'edited' => ['есть правки', 'warning'], 'reviewed' => ['проверено', 'success'], 'stale' => ['план сменился, пересчитать', 'danger'], 'error' => ['ошибка', 'danger']];
@endphp
<div class="windows-house" data-windows-house
     data-settings-url="{{ route('admin.windows.settings.store', ['house' => $model->id]) }}"
     data-compute-url="{{ route('admin.windows.compute', ['house' => $model->id]) }}"
     data-floor-url="{{ url('/admin/windows/floors') }}">
    <style>
        .windows-house .wh-grid { display: grid; grid-template-columns: minmax(260px, 340px) 1fr; gap: 24px; align-items: start; }
        .windows-house .wh-preview { position: relative; border: 1px solid #e0e5ec; border-radius: 4px; background: #fff; }
        .windows-house .wh-preview svg { display: block; width: 100%; height: auto; }
        .windows-house .wh-labels td, .windows-house .wh-labels th { padding: 4px 6px; vertical-align: middle; }
        .windows-house .wh-labels input { min-width: 110px; }
        .windows-house .wh-floors td { padding: 4px 8px; }
        .windows-house .wh-msg { min-height: 1.5em; }
        @media (max-width: 900px) { .windows-house .wh-grid { grid-template-columns: 1fr; } }
    </style>

    <p class="text-muted mb-4">
        Окна находятся сами по картинкам планов этажей. Здесь задаётся север дома и что за каждой стороной подъезда;
        дальше проверьте этажи: на экране этажа щелчок по стрелке разворачивает или убирает окно, щелчок по стене квартиры добавляет.
    </p>

    <div class="wh-grid mb-5">
        <div>
            <label class="form-label" for="wh-north">Север дома, градусы</label>
            <input class="form-control mb-2" id="wh-north" type="number" min="0" max="359.9" step="0.5" data-wh-north
                   value="{{ $windowsSettings->north !== null ? rtrim(rtrim(number_format($windowsSettings->north, 1, '.', ''), '0'), '.') : '' }}" placeholder="например, 255">
            <small class="form-text text-muted mb-3">По часовой стрелке от верха плана этажа до севера. Стрелка «С» на плане ниже должна смотреть на север. Проверить один раз по карте или фото дрона.</small>
            <div class="wh-preview">
                <svg viewBox="0 0 1115 900" aria-label="План этажа и север">
                    @if($windowsPreview)
                        <image href="{{ $windowsPreview['image'] }}" x="0" y="0" width="1115" height="900" preserveAspectRatio="none" opacity="0.75"/>
                    @endif
                    <g transform="translate(985 130)">
                        <circle r="105" fill="#fff" fill-opacity="0.85" stroke="#8e9c74" stroke-width="4"/>
                        <g data-wh-rose transform="rotate({{ (float) ($windowsSettings->north ?? 0) }})">
                            <path d="M0 -92 L20 0 L0 -14 L-20 0 Z" fill="#c0392b"/>
                            <path d="M0 92 L20 0 L0 14 L-20 0 Z" fill="#7f8c8d"/>
                            <text x="0" y="-60" text-anchor="middle" font-size="44" font-weight="700" fill="#fff" stroke="#c0392b" stroke-width="2" paint-order="stroke" transform="translate(0 -12)">С</text>
                        </g>
                    </g>
                </svg>
            </div>
        </div>
        <div>
            {{-- W-20: the side labels («Что за каждой стороной подъезда») are not shown (owner 28.10: «Да, скрыть»); they stay in
                 the database, and saving the north keeps them (WindowsController::storeSettings) --}}
            <button type="button" class="btn btn-primary" data-wh-save>Сохранить север</button>
            <div class="wh-msg mt-2 text-muted" data-wh-settings-msg></div>
        </div>
    </div>

    <div class="d-flex align-items-center mb-3" style="gap: 12px; flex-wrap: wrap;">
        <h4 class="m-0">Этажи</h4>
        <button type="button" class="btn btn-secondary btn-sm" data-wh-compute>Найти окна</button>
        <button type="button" class="btn btn-outline-danger btn-sm" data-wh-compute data-force="1">Найти заново (сбросит правки)</button>
        <span class="wh-msg text-muted" data-wh-compute-msg></span>
    </div>
    <table class="table table-sm wh-floors" data-wh-floors>
        <thead><tr><th>Подъезд</th><th>Этаж</th><th>Окон на плане</th><th>Состояние</th><th></th></tr></thead>
        <tbody>
        @foreach($windowsFloors as $f)
            <tr>
                <td>{{ $f['entrance'] }}</td>
                <td>{{ $f['title'] }}</td>
                <td>{{ $f['plan'] ? $f['windows'] : '' }}</td>{{-- W-21: a read plan with no windows shows 0 --}}
                <td><span class="badge badge-{{ $windowsStates[$f['state']][1] ?? 'secondary' }}" title="{{ $f['error'] }}">{{ $windowsStates[$f['state']][0] ?? $f['state'] }}</span></td>
                <td><a href="{{ route('admin.windows.floor', ['floor' => $f['id']]) }}" target="_blank" rel="noopener">Проверить</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

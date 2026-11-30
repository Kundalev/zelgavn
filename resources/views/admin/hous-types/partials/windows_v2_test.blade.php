{{-- Safe pilot: the original editor DOM is moved here when this tab is active and restored on exit; publication has its own explicit save. --}}
@push('styles')
    <link rel="stylesheet" href="{{ timed_asset('/assets/admin/css/windows-v2-preview.css') }}">
    <link rel="stylesheet" href="{{ timed_asset('/assets/admin/css/windows-v2-polish.css') }}">
    <link rel="stylesheet" href="{{ timed_asset('/assets/admin/css/windows-v2-final-ui.css') }}">
    {{-- Keep both legacy panes/IDs/handlers; hide only their navigation links when 2.0 is enabled. --}}
    <style>
        .card-body > .mb-5 > ul.nav-tabs > .nav-item:has(> a.nav-link[href="#{{ str_slug('Ориентация окон — TEST') }}"]),
        .card-body > .mb-5 > ul.nav-tabs > .nav-item:has(> a.nav-link[href="#{{ str_slug('Окна') }}"]) { display: none !important; }
    </style>
@endpush
@push('scripts')
    <script defer src="{{ timed_asset('/assets/admin/js/windows-v2-preview.js') }}"></script>
@endpush
<div class="wv2 wv2--unified" data-windows-v2-preview
     data-preview-url="{{ route('admin.windows.v2.preview', ['house' => $model->id]) }}"
     data-publication-url="{{ route('admin.windows.v2.visibility.store', ['house' => $model->id]) }}">
    <div class="wv2-head">
        <div>
            <h3>Окна 2.0</h3>
            <p class="text-muted mb-0">Управление окнами дома и проверка результатов</p>
        </div>
        
    </div>
    {{-- UI-only restructuring: original editor stays inside its slot; JS handlers are not re-created. --}}
    <section class="wv2-setup" aria-labelledby="wv2-setup-title-{{ $model->id }}">
        <div class="wv2-section-head">
            <div>
                <h4 id="wv2-setup-title-{{ $model->id }}">1. Параметры дома</h4>
                <p>Ориентация дома и публикация вида из окон.</p>
            </div>
        </div>
        <div class="wv2-editor-panel">
            <div class="wv2-template-panel">
                <div class="wv2-subsection-head">
                    <h4>2. Проверка планировок</h4>
                    <span class="wv2-subsection-note">Общие шаблоны и отдельные планы</span>
                </div>
                <p class="wv2-template-intro">Один шаблон — одна проверка. Этажи с одинаковыми SVG-контурами объединены автоматически. При подтверждении общего шаблона проверьте различия в остеклении: возможна замена существующих окон других этажей.</p>
                <div data-wv2-template-summary class="wv2-template-summary" aria-live="polite"></div>
                <div data-wv2-templates class="wv2-template-list">Загрузка групп планировок…</div>
            </div>
            <div data-wv2-editor-slot><p class="text-muted" data-wv2-editor-placeholder>Переключитесь на эту вкладку: редактор появится здесь.</p></div>
        </div>
    <div class="wv2-visibility">
        <div class="wv2-visibility-copy">
            <h4>Вид из окон на сайте</h4>
            <p class="text-muted mb-1">Публикация для этого дома</p>
        </div>
        <div class="wv2-visibility-actions">
            <label class="wv2-radio"><input type="checkbox" role="switch" data-wv2-visibility disabled aria-label="Показывать вид из окон на публичном сайте"> <span data-wv2-visibility-label>Загрузка…</span></label>
            <button type="button" class="btn btn-primary btn-sm" data-wv2-save-visibility hidden aria-hidden="true" tabindex="-1" disabled>Сохранить публикацию</button>
        </div>
        <div class="wv2-public-status" data-wv2-public-status aria-live="polite">Читаем текущую настройку…</div>
    </div>
    </section>
    <section class="wv2-debug" aria-labelledby="wv2-debug-title-{{ $model->id }}">
        <div class="wv2-section-head">
            <div>
                <h4 id="wv2-debug-title-{{ $model->id }}">3. Диагностика отображения окон</h4>
                <p>Тестовый инструмент для проверки результата на генплане.</p>
            </div>
        </div>
    <div class="wv2-banner" role="note">
        <strong>ТЕСТОВЫЙ ИНСТРУМЕНТ · ТОЛЬКО ПРОСМОТР.</strong> Здесь не нужно ничего заполнять, сохранять или подтверждать. Наведите курсор на квартиру слева, чтобы увидеть существующий обзор на реальном генплане справа. Серый статус означает, что окна не видны с камеры генплана, а не отсутствие окон. После исправления окон нажмите «Обновить данные».
    </div>
    <div class="wv2-statbar" data-wv2-stats>Откройте вкладку для загрузки диагностики.</div>
    <div class="wv2-status" data-wv2-status aria-live="polite"></div>
    <div class="wv2-problems" data-wv2-problems aria-live="polite"></div>
    <div class="wv2-controls">
        <label class="wv2-filter-label" for="wv2-filter-{{ $model->id }}">Показать</label>
        <select class="form-control" id="wv2-filter-{{ $model->id }}" data-wv2-filter>
            <option value="all">Все квартиры</option>
            <option value="error">Только с ошибками</option>
            <option value="warning">Расхождения с файлом генплана</option>
            <option value="without-windows">Ошибка поиска окон / плана</option>
            <option value="unmapped">Нет 3D-геометрии</option>
            <option value="hidden">Окна не видны с ракурса</option>
            <option value="mismatch">Направления отличаются от JSON</option>
        </select>
        <button type="button" class="btn btn-secondary btn-sm" data-wv2-refresh>Обновить данные</button>
        <span class="wv2-legend"><span class="wv2-legend-dot wv2-legend-dot--ok">●</span> всё готово &nbsp; <span class="wv2-legend-dot wv2-legend-dot--hidden">●</span> не видно с ракурса &nbsp; <span class="wv2-legend-dot wv2-legend-dot--warning">●</span> расхождение с JSON &nbsp; <span class="wv2-legend-dot wv2-legend-dot--error">●</span> ошибка</span>
    </div>
    <div class="wv2-layout">
        <div class="wv2-left">
            <h4>Развёртка дома</h4>
            <div class="wv2-houses" data-wv2-houses></div>
        </div>
        <div class="wv2-right">
            <div class="wv2-maphead">
                <h4>Вид из окон — как на публичной странице</h4>
                <span class="wv2-frame-label">Исходный ракурс · без приближения</span>
            </div>
            <div class="wv2-map" data-wv2-map-wrap>
                <svg data-wv2-map role="img" aria-label="Квартира и направления обзора на генплане"></svg>
                <div class="wv2-map-empty" data-wv2-map-empty>Выберите квартиру в развёртке слева.</div>
            </div>
            <div class="wv2-detail" data-wv2-detail>Наведите на квартиру слева: увидите её контур и направления обзора на реальном генплане, а также результат актуального расчёта.</div>
        </div>
    </div>
    </section>
</div>

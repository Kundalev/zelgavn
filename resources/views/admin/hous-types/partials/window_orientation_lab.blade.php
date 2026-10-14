@if(config('window_orientation_lab.enabled') && $model->exists)
    <div
        class="wol-root"
        data-window-orientation-lab
        data-house-id="{{ $model->id }}"
        data-dashboard-url="{{ route('admin.window-orientation-lab.dashboard', ['house' => $model->id]) }}"
        data-compasses-url="{{ route('admin.window-orientation-lab.compasses.store', ['house' => $model->id]) }}"
        data-visibility-url="{{ route('admin.window-orientation-lab.visibility.store', ['house' => $model->id]) }}"
        data-editor-base-url="{{ url('/admin/window-orientation-lab/houses/' . $model->id . '/floors') }}"
        data-compass-image-url="{{ asset('/assets/admin/images/window-orientation-lab/compass.svg') }}"
    >
        <div class="wol-heading">
            <div>
                <div class="wol-kicker">Экспериментальный модуль</div>
                <h3 class="wol-title">Ориентация окон</h3>
                <p class="wol-lead">Работает отдельно от текущих компасов, поля azimut и публичного сайта.</p>
            </div>
            <span class="wol-badge wol-badge--test">TEST</span>
        </div>

        <ol class="wol-steps" aria-label="Этапы настройки ориентации окон">
            <li class="wol-step wol-step--current" data-wol-step="1"><span>1</span> Компас дома</li>
            <li class="wol-step wol-step--locked" data-wol-step="2"><span>2</span> Подъезды</li>
            <li class="wol-step wol-step--locked" data-wol-step="3"><span>3</span> Типовые схемы</li>
            <li class="wol-step wol-step--locked" data-wol-step="4"><span>4</span> Стены с окнами</li>
            <li class="wol-step wol-step--locked" data-wol-step="5"><span>5</span> Сохранение</li>
        </ol>

        <div class="wol-status" data-wol-status aria-live="polite">Загрузка данных дома…</div>
        <div class="wol-dashboard" data-wol-dashboard></div>
        <noscript><div class="wol-error">Для лаборатории требуется JavaScript.</div></noscript>
    </div>
@endif

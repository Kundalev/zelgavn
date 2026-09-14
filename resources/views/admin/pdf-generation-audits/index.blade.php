@extends('admin.layouts.main', ['breadcrumbs' => false])

@push('title', 'Журнал генерации буклетов')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Журнал генерации буклетов</h1>
    </div>

    @if(!$report)
        <div class="alert alert-info">Журналов пока нет. Первый появится после следующей генерации.</div>
    @else
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label for="audit-run"><strong>Запуск</strong></label>
                        <select id="audit-run" class="form-control" onchange="window.location.href=this.value">
                            @foreach($runs as $run)
                                <option
                                    value="{{ route('admin.pdf-generation-audits.index', ['run' => $run['file'], 'tab' => $tab]) }}"
                                    @selected($selectedFile === 'pdf-generation-audits/' . $run['file'])
                                >
                                    {{ \Carbon\Carbon::parse($run['started_at'])->timezone('Europe/Minsk')->format('d.m.Y H:i:s') }}
                                    — {{ ($run['summary']['generated'] ?? 0) }} сгенерировано,
                                    {{ ($run['summary']['not_generated'] ?? 0) }} нет
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col col-md-7 mt-3 mt-md-0">
                        <div><strong>Начало:</strong> {{ \Carbon\Carbon::parse($report['started_at'])->timezone('Europe/Minsk')->format('d.m.Y H:i:s') }}</div>
                        <div><strong>Окончание:</strong> {{ \Carbon\Carbon::parse($report['finished_at'])->timezone('Europe/Minsk')->format('d.m.Y H:i:s') }}</div>
                        <div><strong>Длительность:</strong> {{ $report['duration_seconds'] ?? '—' }} сек.</div>
                        <div><strong>Код завершения:</strong> {{ $report['exit_code'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(!empty($report['snapshot_error']))
            <div class="alert alert-danger">Ошибка снимка данных: {{ $report['snapshot_error'] }}</div>
        @endif

        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'generated' ? 'active' : '' }}"
                   href="{{ route('admin.pdf-generation-audits.index', ['run' => basename($selectedFile), 'tab' => 'generated']) }}">
                    Сгенерировано ({{ $report['summary']['generated'] ?? 0 }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $tab === 'not_generated' ? 'active' : '' }}"
                   href="{{ route('admin.pdf-generation-audits.index', ['run' => basename($selectedFile), 'tab' => 'not_generated']) }}">
                    Не сгенерировано ({{ $report['summary']['not_generated'] ?? 0 }})
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover table-outline table-vcenter mb-0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Объект</th>
                        <th>Дом</th>
                        <th>Статус на момент запуска</th>
                        <th>{{ $tab === 'generated' ? 'Результат' : 'Причина' }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item['id'] }}</td>
                            <td>{{ $item['title'] }}</td>
                            <td>{{ $item['house_title'] ?? '—' }}</td>
                            <td>
                                {{ $item['status'] === null ? '—' : $item['status'] }}
                                @if(!empty($item['status_name']))
                                    — {{ $item['status_name'] }}
                                @endif
                            </td>
                            <td>
                                @if($tab === 'generated')
                                    <span class="badge badge-success">Сгенерировано</span>
                                @else
                                    {{ $item['reason'] ?? 'Причина не указана' }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Записей в этой вкладке нет</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $items->links('pagination::bootstrap-4') }}
        </div>
    @endif
@endsection

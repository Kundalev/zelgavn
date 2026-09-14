@php($title = $title ?? $model->{$model->getTitle() ?? 'title'})
@php($level = $level ?? 0)

<div style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
    @for($i = 0; $i < $level; $i++)
        <span class="badge bg-teal mr-2">
            <i class="fe fe-corner-down-right"></i>
        </span>
    @endfor
    @php($routeName = empty($routeName) ? 'admin.' . (new \App\Services\Model\Admin($model))->getRouteName() : $routeName )
{{--    @php($routeName = 'admin.' . (new \App\Services\Model\Admin($model))->getRouteName())--}}
    <a href="{{ route($routeName . '.edit', $model) }}">
        {{ $title }}
    </a>
</div>
@if($model->url)
    <div class="small " style="max-width: 360px; overflow: hidden; text-overflow: ellipsis;">
        <a class="text-muted" href="{{ $model->url }}/{{ $model->slug }}" target="_blank">
            {{ $model->slug }}
        </a>
    </div>
@endif


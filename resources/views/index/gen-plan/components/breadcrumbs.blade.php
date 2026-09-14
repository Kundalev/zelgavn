<div class="breadcrumbs">
    @foreach($model->breadcrumbs() as $value)
        <div class="item"><a href="{{ $value->showlink() }}">{{ $value->title }}</a></div>
    @endforeach
</div>

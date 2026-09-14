@extends('index2024.layouts.layout', ['body_class' => 'p-text'])

@section('content')
    <div class="l-container-fix-r">
        {{ Breadcrumbs::render('news.show', $article) }}
        <h1 class="b-title-big-3 b-title-big-3_inner-item text-dust">
            {{ $article->title }}
        </h1>
        @if($article->date)
            <span class="b-title-4 text text-l-green">{{ carbon_fdate($article->date, 'DD.MM.Y') }}</span>
        @endif
    </div>
    @if($article->image)
        <section class="b-s-presintation cut-line-top mb-none">
            <div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
                <svg class="icon icon-scroll ">
                    <use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
                </svg>
            </div>
            <div class="b-s-presintation__img-wrap">
                <div class="b-s-presintation__logo-home"></div>
                <img class="b-s-presintation__img" src="{{ optional($article->image)->getUrl('index') }}" alt="" role="presentation"/>
            </div>
        </section>
    @endif

    @if($article->custom_attributes->content_composite)
        {!! $article->custom_attributes->content_composite !!}
    @else
        <section class="b-s-text">
            <div class="l-container-fix-r">
                {!! $article->content !!}
            </div>
        </section>
    @endif

    @include('index2024.partials.callback')
    @include('index2024.partials.construction_progress')
@endsection

@extends('index.root')

@section('pageTitle', $article->title)

@section('content')
    <section class="one-new">
        <div class="container">
            <div class="one-new__date">
                {{ $article->getDateUseMonth() }}
            </div>
            <h1 class="title">
                {{ $article->title }}
            </h1>
            <div class="one-new__img">
                <div class="dots-block"></div>
                <img src="{{ optional($article->image)->getUrl('index') }}" alt="">
            </div>
            <div class="one-new__content">
                <div class="subtitle">
                    {!! $article->short_content !!}
                </div>
                <div class="one-new__text">
                    {!! $article->content !!}
                </div>
            </div>
        </div>
    </section>
    @include('index.components.forms.form-name-phone')
@endsection



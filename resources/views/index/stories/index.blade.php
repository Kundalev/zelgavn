@extends('index.root')

@section('pageTitle', 'Истории')

@section('content')
    <section class="news news_page">
        <div class="container">
            <h1 class="title">
                Истории
            </h1>
            <div class="news__inner" id="js-more-wrapper">
                @include('index.components.stories-items')
            </div>
            @if( $articles->currentPage() < $articles->lastPage())
                <a class="news__more js-show-more" href="#"  data-target="#js-more-wrapper" data-counter="2" data-url="{{ route('index.stories.more') }}">
                    ПОКАЗАТЬ БОЛЬШЕ
                </a>
            @endif
        </div>
    </section>

@endsection



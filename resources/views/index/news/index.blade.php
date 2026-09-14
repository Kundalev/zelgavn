@extends('index.root')

@section('pageTitle', 'Новости')

@section('content')
    <section class="news news_page">
        <div class="container">
            <h1 class="title">
                Новости
            </h1>
            <div class="news__inner" id="js-more-wrapper">
                @include('index.components.news-items')
            </div>
            
            @if( $articles->currentPage() < $articles->lastPage())
                <a class="news__more js-show-more" href="#"  data-target="#js-more-wrapper" data-counter="2" data-url="{{ route('index.news.more') }}">
                    ПОКАЗАТЬ БОЛЬШЕ
                </a>
            @endif
        </div>
    </section>

@endsection



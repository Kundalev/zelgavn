@foreach($articles as $article)
    <div class="news__item item">
        <div class="item__img">
            <img src="{{ optional($article->preview)->getUrl('index') }}" alt="">
        </div>
        <a href="{{ route('index.news.show', ['slug' => $article->slug]) }}" class="item__content">
            <div class="item__desc">
                <div class="item__date">
                    {{ $article->getDateUseMonth() }}
                </div>
                <div class="item__title">
                    {{ $article->title }}
                </div>
                <div class="item__text">
                    {!! $article->short_content !!}
                </div>
            </div>
        </a>
    </div>
@endforeach

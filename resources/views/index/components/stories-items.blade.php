@foreach($articles as $article)
    <div class="news__item item">
        <div class="item__img">
            <img src="{{ optional($article->image)->getUrl('card') }}" alt="">
        </div>
        <a href="{{ route('index.stories.show', ['slug' => $article->slug]) }}" class="item__content">
            <div class="item__desc">
            	@if($article->subtitle)
					<div class="item__date">
						{{ $article->subtitle }}
					</div>
                @endif
                <div class="item__title">
                    {{ $article->title }}
                </div>
            </div>
        </a>
    </div>
@endforeach

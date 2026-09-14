@if($articles->isNotEmpty())
	@foreach($articles as $article)
		<div class="b-article">
			@if($article->tag)
				<a class="b-tag b-tag_dust b-article__tag">{{ $article->tag->title }}</a>
			@endif
			<a class="b-article__img-wrap" href="{{ $article->href }}">
				@if($loop->odd)
					<img class="b-article__img" src="{{ optional($article->preview)->getUrl('short') }}" alt="" role="presentation"/>
				@else
					<img class="b-article__img" src="{{ optional($article->preview)->getUrl('index') }}" alt="" role="presentation"/>
				@endif
			</a>
			<a class="b-title-4 b-article__title" href="{{ $article->href }}">{{ $article->title }}</a>
			<span class="b-article__date">{{ carbon_fdate($article->date, 'DD MMMM Y') }}</span>
		</div>
	@endforeach
@endif

@extends('index2024.layouts.layout', ['body_class' => 'p-articles'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('news.index') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">Новости</h1>
		<div class="b-tags">
			<span class="b-title-5 b-tags__title">Сортировать по </span>
			<div class="b-tags__list">
				<a class="b-tag b-tags__tag {{ request()->input('tag_id') ? '' : 'js-act' }}"  href="{{ route('index.news.index') }}">Дате</a>
				@if($tags->isNotEmpty())
					@foreach($tags as $tag) 
						<a class="b-tag b-tags__tag {{ request()->input('tag_id') == $tag->id ? 'js-act' : '' }}" href="{{ route('index.news.index', ['tag_id' => $tag->id]) }}">{{ $tag->title }}</a>
					@endforeach
				@endif
			</div>
		</div>
		<div class="b-articles js-ajax-list">
			@include('index2024.news.list')
		</div>
		<div class="b-articles">
			{{ $articles->withQueryString()->links('index2024.partials.pagination_ajax') }}
		</div>
	</div>
	@include('index2024.inc.about_developer')
@endsection
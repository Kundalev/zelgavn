@extends('index2024.layouts.layout', ['body_class' => 'p-text'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('stories.index') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">Истории</h1>
		<div class="b-articles js-ajax-list">
			@include('index2024.stories.list')
		</div>
		<div class="b-articles">
			{{ $articles->withQueryString()->links('index2024.partials.pagination_ajax') }}
		</div>
	</div>
	@include('index2024.inc.about_developer')
@endsection
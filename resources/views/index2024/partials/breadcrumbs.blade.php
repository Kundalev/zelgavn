@if (!$breadcrumbs->isEmpty())
	<nav class="b-breadcrumbs">
		@foreach ($breadcrumbs as $breadcrumb)
			@if(is_null($breadcrumb->url) || $loop->last)
				<span class="b-breadcrumbs__item b-breadcrumbs__item_current"><span>{{ $breadcrumb->title }}</span></span>
			@else
				<a class="b-breadcrumbs__item" href="{{ $breadcrumb->url }}">
					<span>{{ $breadcrumb->title }}</span>
				</a>
			@endif
		@endforeach
	</nav>
@endif

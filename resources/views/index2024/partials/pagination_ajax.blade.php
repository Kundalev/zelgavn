@if ($paginator->hasPages())
	@if ($paginator->hasMorePages())
		<a class="b-btn b-btn_lg b-btn_brand b-articles__btn js-load-more snow-bg snow-top-first" data-href="{{ $paginator->nextPageUrl() }}">Показать еще</a>
	@endif
@endif

@extends('index2024.layouts.layout', ['body_class' => 'p-favorite'])

@section('content')

	<div class="l-container-fix">
		{{ Breadcrumbs::render('favorites') }}
		<div class="b-title-big-wrap">
			<span class="b-title-big-2 text-dark-gray"> <span>Избранное</span></span>
		</div>
	</div>
	<section class="b-favorite" data-js-sort="true">
		<div class="l-container">
			<div class="b-favorite__items">
				<span class="b-favorite__label">Все объекты</span>
				<div class="b-favorite__btns">
					<div class="b-dropdown b-dropdown_sort" data-dropdown="true" data-js-sort-by="true">
						<input type="hidden" value="{{ request()->input('sort_value') }}" />
						<div class="b-dropdown__input" data-dropdown-input="true">
							<span class="b-dropdown__input-text" data-dropdown-input-text="true">
								@php
									$sortText = 'Сортировать';

									// Проверяем, есть ли параметры сортировки в URL
									if (request()->has('sort_field') && request()->has('sort_order')) {
											$sortField = request()->input('sort_field');
											$sortOrder = request()->input('sort_order');

											if ($sortField == 'price' && $sortOrder == 'asc') {
													$sortText = 'Сначала дешевле';
											} elseif ($sortField == 'price' && $sortOrder == 'desc') {
													$sortText = 'Сначала дороже';
											} elseif ($sortField == 'square_value' && $sortOrder == 'asc') {
													$sortText = 'Сначала с меньшей площадью';
											} elseif ($sortField == 'square_value' && $sortOrder == 'desc') {
													$sortText = 'Сначала с большей площадью';
											}
									}
							@endphp
							{{ $sortText }}
							</span></div>
						<div class="b-dropdown__container">
							<a class="b-dropdown__link" data-dropdown-link="true" data-value="0">Сначала дешевле</a>
							<a class="b-dropdown__link" data-dropdown-link="true" data-value="1">Сначала дороже</a>
							<a class="b-dropdown__link" data-dropdown-link="true" data-value="2">Сначала с меньшей площадью</a>
							<a class="b-dropdown__link" data-dropdown-link="true" data-value="3">Сначала с большей площадью</a>
						</div>
					</div>
					<a class="b-btn-share" data-share-link="{{ url('/favorites?token=' . $token) }}"><img class="b-btn-share__icon" src="{{ asset('assets/index2024/img/share.svg') }}" alt="" role="presentation" /><span>Поделиться</span></a>
				</div>
			</div>
			<div class="b-favorite__grid" data-js-sort-container="true">
			    @each('index2024.apartments.card', $apartments, 'apartment', 'index2024.apartments.empty')
			</div>
		</div>
	</section>
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection

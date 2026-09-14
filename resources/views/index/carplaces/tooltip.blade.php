<a class='parking-detail__remove' data-close-tooltip='true'>
	<svg>
		<use xlink:href='https://zelgavan.by/assets/index/img/vector.svg#close'></use>
	</svg>
</a>
<div class='parking-detail__row'>
	<span class='custom-tooltip__title'>{{ $carplace->title }}</span>
</div>
<div class='parking-detail__row'>
	<span class='custom-tooltip__title'>
		@if($carplace->status == 1)
			<p class='custom-tooltip__text'>Доступно к продаже</p>
		@elseif($carplace->status == 3)
			<p class='custom-tooltip__text'>Забронировано</p>
		@else
			<p class='custom-tooltip__text'>Продано</p>
		@endif
	</span>
</div>
@if($carplace->square_value)
	<div class='parking-detail__row'>
		<span class='custom-tooltip__title'>{{ $carplace->square_value }} м <sup>2</sup></span>
	</div>
@endif
<div class='parking-detail__row'>
	@if($carplace->price > 0)
		<div class='custom-tooltip__price-wrap'>
			<span class='custom-tooltip__price-wrap-icon'><img src={{ asset('assets/index/img/price.svg') }} /></span>
			<div>
				<span class='custom-tooltip__price-wrap-price'>Цена {{ number_format($carplace->priceUsd, 0, '.', ' ') }}&nbsp;$</span>
			</div>
		</div>
	@endif
</div>
<div class='parking-detail__row'>
	<p class='custom-tooltip__text-sm'>* Стоимость в USD указана справочно. Все расчеты
		производятся в бел. рублях по курсу НБРБ на дату оплаты.
	</p>
</div>
<div class='parking-detail__row'>
	<a class='btn-green js-carplace-to-popup' href='#' data-toggle='modal' data-target='#modal-carplace-request' data-name='{{ $parking->title }} {{ $carplace->title }}'>хочу это место</a>
</div>


<span class='custom-tooltip__title'>{{ $apartment->title }}</span>
<div class='custom-tooltip__list'>
	@if($apartment->rooms)
	<div class='custom-tooltip__list-item'>
		<img src={{ asset('assets/index/img/bedrooms.svg') }} />
		<span class='custom-tooltip__list-item-title'>{{ $apartment->rooms }}-комнатная</span>
	</div>
	@endif
	@if($apartment->square_value)
	<div class='custom-tooltip__list-item'>
		<img src={{ asset('assets/index/img/square.svg') }} />
		<span class='custom-tooltip__list-item-title'>{{ $apartment->square_value }} м<sup>2</sup></span>
	</div>
	@endif
</div>

@if($apartment->price > 0 && $apartment->status != 5)
	<div class='custom-tooltip__price-wrap'>
		<span class='custom-tooltip__price-wrap-icon'><img src={{ asset('assets/index/img/price.svg') }} /></span>
		<div>
			<span class='custom-tooltip__price-wrap-price'>Цена {{ number_format($apartment->priceUsd, 0, '.', ' ') }}&nbsp;$</span>
			@if($apartment->furnished)
				<span class='custom-tooltip__price-wrap-caption'>С отделкой</span>
			@endif
		</div>
	</div>
@endif

@if($apartment->status == 1)
	<p class='custom-tooltip__text'>Доступна к продаже</p>
@elseif($apartment->status == 3)
	<p class='custom-tooltip__text'>Забронирована</p>
@elseif($apartment->status == 5)
	<p class='custom-tooltip__text'>Скоро в продаже</p>
@else
	<p class='custom-tooltip__text'>Продана</p>
@endif
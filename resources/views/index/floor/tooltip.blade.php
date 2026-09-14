<span class='custom-tooltip__title'>Подъезд №{{ $floor->entrance_number }}, Этаж №{{ $floor->floor_number }}</span>
@if($ct = $floor->apartmentsSelling()->count())
	<div class='item__desc-list'>
		<span class='item__desc-list-icon'><img src={{ asset('assets/index/img/house_count.svg') }}></span>
		<span class='item__desc-list-title'>{{ $ct }} {{ plural(['квартира', 'квартиры', 'квартир'], $ct) }}</span>
	</div>
	<div class='item__desc-list'>
		<span class='item__desc-list-icon'><img src={{ asset('assets/index/img/price.svg') }}></span>
		<span class='item__desc-list-title'>От {{ number_format($floor->apartmentsSellingMinPriceM, 0,'.',' ') }}$ / м2</span>
	</div>
@else
	<div class='item__desc-list'>
		<span class='item__desc-list-icon'><img src={{ asset('assets/index/img/house_count.svg') }}></span>
		<span class='item__desc-list-title'>квартиры распроданы</span>
	</div>
@endif
<a class='custom-tooltip__link' href='{{ route('index.house.type.floor.show', ['type_slug' => $houseType->slug, 'floor_slug' => $floor->slug]) }}'>Перейти к этажу</a>
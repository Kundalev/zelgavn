<span class='custom-tooltip__title'>Уровень {{ $parkingLevel->level_number }}</span>
@if($ct = $parkingLevel->carplacesSelling()->count())
	<div class='item__desc-list'>
		<span class='item__desc-list-icon'><img src={{ asset('assets/index/img/house_count.svg') }}></span>
		<span class='item__desc-list-title'>{{ $ct }} {{ plural(['машиноместо', 'машиноместа', 'машиномест'], $ct) }}</span>
	</div>

@else
	<div class='item__desc-list'>
		<span class='item__desc-list-icon'><img src={{ asset('assets/index/img/house_count.svg') }}></span>
		<span class='item__desc-list-title'>машиноместа распроданы</span>
	</div>
@endif
<a class='custom-tooltip__link' href='{{ route('index.parkings.level.show', ['type_slug' => $parking->slug, 'level_slug' => $parkingLevel->slug]) }}'>Перейти к уровню</a>
@php
	$housType = $apartment->getHousType();
	$floor = $apartment->getFloor();
@endphp

<a href="{{ $apartment->getHref() }}" class="room-item room-list__item">
	<div class="room-item__col">
		<img class="room-item__img" src="{{ optional($apartment->image)->getUrl('preview') }}">
	</div>
	<div class="room-item__col">
		<div class="room-item__top-titles-wrap">
			@if($housType)
				<span class="room-item__top-title">{{ $housType->title }}</span>
			@endif
			@if($floor)
				@if($floor->entrance_number)
					<span class="room-item__top-title">{{ $floor->entrance_number }} подъезд</span>
				@endif
				@if($floor->floor_number)
					<span class="room-item__top-title">{{ $floor->floor_number }} этаж</span>
				@endif
			@endif
		</div>
		<h3 class="room-item__title">{{ $apartment->showTitle }}</h3>
		<div class="room-item__bottom">
			<div class="room-item__btns-wrap">
				@if($apartment->statusData())
					<span class="b-custom-btn {{ $apartment->statusData()->btn_class }} room-item__btn">
						<span class="b-custom-btn__text">{{ $apartment->statusData()->title }}</span>
					</span>
				@endif
			</div>
		</div>
	</div>
	<div class="room-item__col">
		<span class="b-btn b-btn_transparent room-item__btn-more">
			<span class="room-item__btn-more-text">Подробнее</span>
			<img class="room-item__btn-img" src="/img/arr-next.svg">
		</span>
	</div>
</a>
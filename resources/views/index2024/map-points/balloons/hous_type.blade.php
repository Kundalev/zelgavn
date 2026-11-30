@php
	$prefetched = $context === 'realty-type' || (in_array($context, ['genplan', null], true) && $object->getAttribute('genplan_data_preloaded'));
	$realtyType = $prefetched ? $object->realityTypes->first() : $object->getRealityType();
	$quarterTitle = $prefetched ? optional($object->quarters->first())->shortTitle : $object->quarterTitle;
	$availableApartmentsCount = $prefetched
		? (int) $object->getAttribute('available_apartments_count')
		: $object->apartmentsCt;
	$availableMinPriceM = $prefetched
		? (float) $object->getAttribute('available_min_price_m')
		: $object->apartmentsMinPriceM;

	$isParking = $isParking ?? false;

	$info = [];
	$info[] = $quarterTitle ?: '';
	$info[] = optional($object->cusom_attributes)->finish_date_str ? optional($object->cusom_attributes)->finish_date_str : '';
	$infoStr = implode(',', $info);

	$additionally = $apartmentsStr = $price = '';
	if($realtyType && $realtyType->no_apartments){
		if(optional($object->custom_attributes)->additionally) $additionally = optional($object->custom_attributes)->additionally;
		if(optional($object->custom_attributes)->promo){
			$price = optional($object->custom_attributes)->promo;
		}elseif($availableMinPriceM > 0){
			$price = 'от '.number_format($availableMinPriceM, 0,'',' ').'$/м²';
		}
	}else{
		if(!$isParking){
			$apartmentsStr = $availableApartmentsCount > 0
				? $availableApartmentsCount.' '.plural(['квартира','квартиры','квартир'], $availableApartmentsCount)
				: 'Нет доступных квартир';
		}
		$price = $availableMinPriceM > 0
			? 'от '.number_format($availableMinPriceM, 0,'',' ').'$/м²'
			: '';
	}

	$image = $object->mapBalloon ? optional($object->mapBalloon) : optional($object->mainImage);
	$objectNumber = trim((string) optional($object->custom_attributes)->object_number);
	if ($context === 'genplan' && isset($mapNumber) && $mapNumber !== '') {
		$objectNumber = $mapNumber;
	}
@endphp
<a href='{{ $object->href }}' class='b-s-choose-housing__point-link' data-point-map='true' data-mod='{{ $object->houseNumber }}' data-caption='{{ $object->houseTypeTitle }}' data-image='{{ $image->getUrl('balloon') }}' data-info='{{ $infoStr }}' data-apartmens='{{ $apartmentsStr }}' data-price='{{ $price }}' data-additionally='{{ $additionally }}'>
	@if($context === 'genplan')
		<span class="b-genplan-house-marker{{ isset($mapNumber) && $mapNumber !== '' ? ' b-genplan-house-marker_custom' : '' }}">
			@if($objectNumber !== '')
				<span class="b-genplan-house-marker__number">{{ $objectNumber }}</span>
			@else
				<img class="b-genplan-house-marker__icon" src="/assets/index2024/img/home.svg" alt="">
			@endif
		</span>
	@else
		<img class="b-s-territory-pointer__img" loading="lazy" src="{{ optional($object->mainImage)->getUrl('point') }}">
	@endif
<a/>

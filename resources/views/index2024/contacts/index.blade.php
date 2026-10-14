@extends('index2024.layouts.layout', ['body_class' => 'p-contacts'])

@push('styles')
	<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/contacts-directions.css') }}">
@endpush

@section('content')
		<div class="l-container-fix">
		{{ Breadcrumbs::render('contacts') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">Контакты</h1>
	</div>

	{{--
	<section class="b-s-presintation cut-line-top">
		<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
			<svg class="icon icon-scroll ">
				<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
			</svg>
		</div>

		<div class="b-s-presintation__img-wrap">
			<div class="b-s-presintation__logo-home"></div>
			@if($textComponent->image)
				<img class="b-s-presintation__img" src="{{ optional($textComponent->image)->getUrl('index') }}" alt="" role="presentation"/>
			@else
				<img class="b-s-presintation__img" src="/assets/index2024/img/main-contacts.jpg" alt="" role="presentation"/>
			@endif
		</div>
	</section>
	--}}
	<section class="b-s-info">
		<div class="l-container-fix">
			<span class="b-title-3 b-title-3_content-sm text-dust">Офис <span class="text-dark-gray">продаж</span></span>
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<div class="b-contacts__grid">
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/home.svg" alt="" role="presentation"/>
						<span class="b-title-4 b-contact-card__title">{!! $setting->custom_attributes->address !!}</span>
					</div>
				</div>
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/tel.svg" alt="" role="presentation"/>
						<a class="b-title-4 b-contact-card__title" href="{{ 'tel:' . $setting->custom_attributes->phone_clear }}">{{ $setting->custom_attributes->phone }}</a>
					</div>
				</div>
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/calendar.svg" alt="" role="presentation"/>
						{!! $setting->custom_attributes->work_time !!}
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="b-s-info">
		<div class="l-container-fix">
			<img class="b-s-info__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation"/>
			<span class="b-title-3 b-title-3_content-sm text-dust">Офис <span class="text-dark-gray">"Ключи от вашего дома"</span></span>
		</div>
		<div class="l-container-fix-r b-s-presintation__bottom">
			<div class="b-contacts__grid">
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/home.svg" alt="" role="presentation"/>
						<span class="b-title-4 b-contact-card__title">аг. Колодищи,<br> ул. Лавандовая 16</span>
					</div>
				</div>
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/tel.svg" alt="" role="presentation"/>
						<a class="b-title-4 b-contact-card__title" href="tel:+375291610055">+375 (29) 161 00 55</a>
						<a class="b-title-4 b-contact-card__title" href="tel:+375291610044">+375 (29) 161 00 44</a>
						<a class="b-title-4 b-contact-card__title" href="tel:+375291610033">+375 (29) 161 00 33</a>
					</div>
				</div>
				<div class="b-contacts__col">
					<div class="b-contact-card">
						<img class="b-contact-card__img" src="/assets/index2024/img/calendar.svg" alt="" role="presentation"/>
						<span class="b-title-4 b-contact-card__title">пн-пт: 9.00 - 18.00, <br> обед с 13.00 до 14.00</span> <br> <span class="b-title-4 b-contact-card__title">сб-вс: выходной</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{--
	<section class="b-s-info">
		<div class="l-container-fix">
			<img class="b-s-info__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation"/>
			<span class="b-title-3 b-title-3_content-sm text-dust">{!!  $textComponent->custom_attributes->title !!}</span>
			<div class="b-s-info__text">
				{!! $textComponent->custom_attributes->content !!}
			</div>
			<div class="b-btns-row">
				<a class="b-btn b-btn_lg b-btn_dust im-popup-link snow-bg snow-top-first" data-href="/popups/callback" data-form_name="Форма записи на экскурсию">Записаться на экскурсию</a>
				@if($routeImage = $textComponent->getRouteImage())
					<a class="b-btn b-btn_lg b-btn_transparent" href="{{ $routeImage->getUrl('index') }}" data-fancybox="route">Схема проезда</a>
				@endif
				<a class="b-btn b-btn_lg b-btn_transparent" href="#how-to-get">Как добраться</a>
			</div>
		</div>
	</section>
	--}}
	<style>
		.b-map_contacts .leaflet-div-icon.new-osm-marker {
			width: 26px;
			height: 40px;
			border: 0;
			background: transparent;
			color: #4a6244;
		}

		.b-map_contacts .new-osm-marker svg {
			display: block;
		}

		.b-map_contacts .leaflet-popup-content-wrapper {
			border-radius: 4px;
		}

		.b-map_contacts .leaflet-popup-content {
			margin: 12px 16px;
			font-family: inherit;
			line-height: 1.4;
		}
		.leaflet-tooltip-right:before{
			content: none;
		}
	</style>

	@include('index2024.contacts.partials.directions')

	<div class="b-map b-map_contacts" id="contacts-map" role="region" aria-label="Карта расположения офиса продаж"></div>

	@prepend('scripts')
		<script src="{{ timed_asset('/assets/index2024/js/contacts-directions.js') }}"></script>
		<script>
			(function () {
				function initOsmMap() {
					const container = document.getElementById('contacts-map');

					if (!container || typeof L === 'undefined') {
						return;
					}

					const offices = [
						{
							coordinates: [53.892676, 27.741879],
							title: 'Парковка',
						},
						{
							coordinates: [53.8927333, 27.7419323],
							title: 'Офис продаж',
							address: 'ЖК «Зеленая Гавань»'
						}
					];
					const map = L.map(container, {
						scrollWheelZoom: false
					});

					map.attributionControl.setPrefix(false);

					L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
						maxZoom: 19,
						attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
					}).addTo(map);

					const markerIcon = L.divIcon({
						className: 'new-osm-marker',
						html: '<svg width="26" height="40" viewBox="0 0 26 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="map-circle-placemark__outline" fill-rule="evenodd" clip-rule="evenodd" d="M11.3083 25.9017C4.92716 25.0722 0 19.6138 0 13.0054C0 5.82366 5.81937 0 13 0C20.1806 0 26 5.82366 26 13.0054C26 14.7335 25.662 16.3876 25.0468 17.9014C23.6987 21.4768 20.8429 26.3559 18.2575 30.4453C15.6392 34.5867 13.1829 38.0963 12.5474 38.9697C12.048 39.6559 11.2783 39.9965 10.5201 39.9965C8.83647 39.9965 7.62976 38.3765 8.10664 36.765M11.3083 25.9017L8.10754 36.762Z" fill="white"></path><path d="M13.8749 24.2678C13.9135 24.1384 13.8095 24.0097 13.6746 24.0129C13.4514 24.0181 13.2265 24.0109 13 24.0109C6.92487 24.0109 2 19.0836 2 13.0054C2 6.9273 6.92487 2 13 2C19.0751 2 24 6.9273 24 13.0054C24 14.4798 23.7102 15.8865 23.1845 17.1716C20.6578 23.8985 12.1494 36.1173 10.9302 37.793C10.8334 37.9259 10.6845 37.9965 10.5201 37.9965C10.1744 37.9965 9.92608 37.6634 10.0246 37.3318L13.8749 24.2678Z" fill="currentColor"></path><path d="M13 20.9982C17.4183 20.9982 21 17.4165 21 12.9982C21 8.57992 17.4183 4.9982 13 4.9982C8.58172 4.9982 5 8.57992 5 12.9982C5 17.4165 8.58172 20.9982 13 20.9982Z" fill="white"></path></svg>',
						iconSize: [26, 40],
						iconAnchor: [13, 40],
						popupAnchor: [0, -40]
					});

					offices.forEach(function (office) {
						const popupContent = office.address
							? '<strong>' + office.title + '</strong><br>' + office.address
							: '<strong>' + office.title + '</strong>';

						L.marker(office.coordinates, { icon: markerIcon })
							.addTo(map)
							.bindPopup(popupContent, { closeButton: false })
							.bindTooltip(
								'<div class="map-circle-placemark__caption">' + office.title + '</div>',
								{
									direction: 'right',
									offset: [12, -27],
									permanent: true
								}
							);
					});

					if (window.ContactsDirections) {
						window.ContactsDirections.applyResponsiveMapView({
							map: map,
							leaflet: L,
							markerCoordinates: offices.map(function (office) {
								return office.coordinates;
							}),
							viewportWidth: window.innerWidth
						});
					} else {
						map.setView([53.892874788079105, 27.742674947791496], 19);
					}
				}

				if (document.readyState === 'loading') {
					document.addEventListener('DOMContentLoaded', initOsmMap);
				} else {
					initOsmMap();
				}
			})();
		</script>
	@endprepend

	@include('index2024.partials.callback2', ['formName' => 'Форма записи на консультацию'])
@endsection

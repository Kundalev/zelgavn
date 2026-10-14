@extends('index2024.layouts.layout', ['body_class' => 'p-contacts'])

@section('content')
		<div class="l-container-fix">
		{{ Breadcrumbs::render('contacts') }}
		<h1 class="b-title-big-2 b-title-big-2_content text-dark-gray">Контакты</h1>
	</div>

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
			</div>
		</div>
	</section>
	<div class="b-map">
		
		<iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A156c0122a141472ad6ba133bbe972f217895965b493393be4cdd501a5c9ccc2b&amp;source=constructor" width="100%" height="584" frameborder="0"></iframe>
	</div>
	@include('index2024.partials.callback2', ['formName' => 'Форма записи на консультацию']))
@endsection
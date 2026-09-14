@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '12-01';
    $end = '01-31';
@endphp

<div class="b-modal b-burger-menu" data-modal="burger-menu">
	<div class="b-burger-menu__box-tippy" data-box-tippy-burger-menu="true"></div>
	<div class="b-burger-menu__header">
		<div class="b-burger-menu__header-l">
			<a class="b-burger js-act" href="#" data-modal-close="true">
				<span></span>
				<span></span>
				<span> </span>
			</a>
		</div>
		<div class="b-burger-menu__header-c">
			@if(request()->is('/'))
				<span class="b-logo">
					@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
						<img class="b-logo__icon-cap_burger" src="/assets/index2024/img/snow-h.svg" alt="">
					@endif
					<img class="b-logo__icon" src="/assets/index2024/img/logo-white-second.svg" />
				</span>
			@else
				<a class="b-logo" href="/">
					@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
						<img class="b-logo__icon-cap_burger" src="/assets/index2024/img/snow-h.svg" alt="">
					@endif
					<img class="b-logo__icon" src="/assets/index2024/img/logo-white-second.svg" />
				</a>
			@endif
		</div>
		<div class="b-burger-menu__header-r">
			<button class="b-btn b-btn_lg b-btn_outline-light-green b-burger-menu__btn d-md-none" data-dropdown-burger-menu="order-call" aria-expanded="false">Заказать звонок</button>
			<button class="b-btn b-btn_lg b-btn_brand b-burger-menu__btn" data-dropdown-burger-menu="choose-property" aria-expanded="false">Выбрать недвижимость</button>

{{--			<a class="b-btn b-btn_lg b-btn_brand" type="button" data-dropdown-custom="choose-property">Выбрать недвижимость</a>--}}
		</div>
	</div>
	<div class="b-burger-menu__body">
		<div class="b-burger-menu__body-l">
			@include('index2024.menus.burger')
		</div>
		<div class="b-burger-menu__body-r">
			<span class="b-title-2">Город на природе </span>
		</div>
	</div>
</div>

<div class="d-none">
	<div class="b-choose-property" data-dropdown-content="choose-property">
		<a class="b-choose-property__item" href="{{ route('index.realty.search.index') }}">
			<span class="b-choose-property__icon-wrap">
				<svg class="icon icon-parameters ">
				  <use xlink:href="/assets/index2024/img/sprite.svg#parameters"></use>
				</svg>
			</span>
			<span class="b-choose-property__title">Выбор <br>по параметрам</span>
			<span class="b-btn b-btn_outline-light-green b-btn_square-md">
				<svg class="icon icon-arrow-right ">
				  <use xlink:href="/assets/index2024/img/sprite.svg#arrow-right"></use>
				</svg>
			</span>
		</a>
		<a class="b-choose-property__item" href="{{ route('index.immovables.index') }}">
			<span class="b-choose-property__icon-wrap">
				<svg class="icon icon-eye ">
				  <use xlink:href="/assets/index2024/img/sprite.svg#eye"></use>
				</svg>
			</span>
			<span class="b-choose-property__title">Выбор <br>по типам домов</span>
			<span class="b-btn b-btn_outline-light-green b-btn_square-md">
				<svg class="icon icon-arrow-right ">
				  <use xlink:href="/assets/index2024/img/sprite.svg#arrow-right"></use>
				</svg>
			</span>
		</a>
	</div>
	<div class="b-contacts-drop js-act" data-dropdown-content="order-call">
		<div class="b-contacts-drop__drop">
			<div class="b-contacts-drop__top">
				<span class="b-contacts-drop__title">Мы рады проконсультировать вас по любым вопросам</span>
				@if(setting('sales_phone'))
					<a class="b-contacts-drop__link" href="tel:{{ phone(setting('sales_phone')) }}">{{ setting('sales_phone') }}</a>
				@endif
			</div>
			<a class="b-btn b-btn_md b-btn_beige b-btn_full im-popup-link" data-href="{{ route('index.popup', 'callback') }}" data-form_name="Форма заказать звонок (моб версия)">Заказать звонок</a>
			<div class="b-contacts-drop__socials">
				<div class="b-contacts-drop__or"><span>или</span>
				</div>
				<div class="b-contacts-drop__row">
					@if(setting('tg'))
						<a class="b-btn b-btn_md b-btn_gray-brd" href="{{ setting('tg') }}" target="_blank">
							<img class="b-btn__icon" src="/assets/index2024/img/tg.svg" alt="" role="presentation"/>
						</a>
					@endif
					@if(setting('viber'))
						<a class="b-btn b-btn_md b-btn_gray-brd" href="{{ setting('viber') }}" target="_blank">
							<img class="b-btn__icon" src="/assets/index2024/img/viber.svg" alt="" role="presentation"/>
						</a>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>



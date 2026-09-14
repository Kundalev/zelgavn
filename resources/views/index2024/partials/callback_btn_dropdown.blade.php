<div class="b-contacts-drop__drop">
	<div class="b-contacts-drop__top">
		<span class="b-contacts-drop__title">Мы рады проконсультировать вас по любым вопросам</span>
		@if(setting('sales_phone'))
			<a class="b-contacts-drop__link" href="tel:{{ phone(setting('sales_phone')) }}">{{ setting('sales_phone') }}</a>
		@endif
	</div>
	<a class="b-btn b-btn_md b-btn_beige b-btn_full im-popup-link snow-bg snow-top-third" data-href="{{ route('index.popup', 'callback') }}" data-form_name="{{ $formName ?? '' }}">Заказать звонок</a>
	 <div class="b-contacts-drop__socials">
		<div class="b-contacts-drop__or">
			<span>или</span>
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
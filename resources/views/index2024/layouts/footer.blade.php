<footer class="l-footer">
	<div class="l-footer__pattern"></div>
	<div class="l-container-fix-r">
		<div class="l-footer__top">
			<div class="l-footer__top-l">
				@if(request()->is('/'))
					<span class="b-logo">
						<img class="b-logo__img" src="/assets/index2024/img/logo-footer.svg" alt="" role="presentation"/>
					</span>
				@else
					<a class="b-logo" href="/">
						<img class="b-logo__img" src="/assets/index2024/img/logo-footer.svg" alt="" role="presentation"/>
					</a>
				@endif
			</div>
			<div class="l-footer__top-r">
				<a class="b-btn b-btn_lg b-btn_transparent im-popup-link" href="{{ route('index.popup', 'callback') }}" data-form_name="Форма онлайн-консультация  (футер)">Онлайн-консультация</a>
				<button class="b-btn b-btn_lg b-btn_l-gray snow-bg snow-top-second" type="button" data-dropdown-custom="choose-property" aria-expanded="true">Выбрать недвижимость</button>
			</div>
		</div>
		<div class="l-footer__contacts">
			<span class="l-footer__contact-title">Зеленая гавань — жилой комплекс в 3,5 км от Минска в окружении природного заказника Стиклево</span>
			@if(setting('sales_phone'))
				<div class="b-contact-item uppercase">
					<span class="b-contact-item__title">Офис продаж</span>
					<a class="b-contact-item__link" href="tel:{{ phone(setting('sales_phone')) }}">{{ setting('sales_phone') }}</a>
				</div>
			@endif
			@if(setting('address'))
				<div class="b-contact-item">
					<span class="b-contact-item__title uppercase">адрес</span>
					<p class="b-contact-item__text">{!! setting('address') !!}</p>
				</div>
			@endif

			@if(setting('work_time'))
				<div class="b-contact-item">
					<span class="b-contact-item__title uppercase">Режим работы</span>
					<p class="b-contact-item__text">{!! setting('work_time') !!}</p>
				</div>
			@endif
		</div>
		<form class="l-footer__form _form" action="{{ route('index.form', 'callback_short') }}" method="POST" data-success_popup="success_request">
			<button class="b-btn b-btn_lg b-btn_l-gray l-footer__submit snow-bg snow-top-second" type="submit">Отправить заявку</button>
			<input class="b-input" type="text" placeholder="Ваше имя" name="name" required>
			<div class="b-tel" data-js-tel="true">
				<div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
					<div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
					</div>
				</div><input class="b-input b-input_tel" type="text" placeholder="_________" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone">
			</div>
			<input type="hidden" name="form_name" value="Форма онлайн-консультация  (футер)">
		</form>
		<div class="l-footer__info">
			<p class="l-footer__info-text">Данные из формы используются для ответа на вашу заявку. Подробнее — в
				<a href="/pages/usloviya-obrabotki">условиях обработки персональных данных</a>
			</p>
			<div class="b-social">
				@if(setting('inst'))
					<a class="b-social__item" href="{{ setting('inst') }}" target="_blank" rel="nofollow">
						<svg class="icon icon-insta ">
							<use xlink:href="/assets/index2024/img/sprite.svg#insta"></use>
						</svg>
					</a>
				@endif
				@if(setting('tg'))
					<a class="b-social__item" href="{{ setting('tg') }}" target="_blank" rel="nofollow">
						<svg class="icon icon-tg ">
							<use xlink:href="/assets/index2024/img/sprite.svg#tg"></use>
						</svg>
					</a>
				@endif
				@if(setting('viber'))
					<a class="b-social__item" href="{{ setting('viber') }}" target="_blank" rel="nofollow">
						<svg class="icon icon-vb ">
							<use xlink:href="/assets/index2024/img/sprite.svg#vb"></use>
						</svg>
					</a>
				@endif
                    @if(setting('youtube'))
                        <a class="b-social__item" href="{{ setting('youtube') }}" target="_blank" rel="nofollow">
                                <img src="/assets/index2024/img/sprite-svg/yt.svg" alt="">
                        </a>
                    @endif
			</div>
		</div>
		@include('index2024.menus.footer')
		<div class="l-footer__copy">
			<div class="b-f-copy">
				<p>Представленная на сайте информация, включая характеристики, условия приобретения, цены и акции, не является публичной офертой. Актуальную информацию о наличии и стоимости жилых помещений и машино-мест, условиях их приобретения уточняйте по телефону или в офисе продаж.
Приведенные на сайте генплан, иллюстрации и планировочные решения носят информационный (схематичный) характер и отображают ключевые принципы и концепцию объектов. Застройщик оставляет за собой право изменять отдельные элементы концепции, сохраняя заявленную функциональную составляющую.</p>
				<p>© 2015-2026 ООО "Зеленая гавань". УНП 691797838. Все права защищены. </p>
			</div>
			<div class="b-f-links">
				<a class="b-f-links__link" href="/pages/privacy_policy">Политика конфиденциальности</a>
				<a class="b-f-links__link" href="/pages/privacy_policy#withdraw-consent">Отозвать согласие</a>
				<a class="b-f-links__link" data-open-cookies-popup="true">Настройка cookie</a>
			</div>
			<div class="l-footer__care-wrap">
				<span class="l-footer__care-caption">Напишите нам и мы вам поможем</span>
				<a class="b-custom-btn b-custom-btn_white" href="{{ route('index.forms.show', 'care') }}">
					<img class="icon" src="/assets/index2024/img/care_black.svg">
					<span>Служба заботы о клиентах</span>
				</a>
			</div>
		</div>
		<div class="l-footer__logos">
			<div class="l-footer__logos-l">
				<a class="b-logo" href="https://a-100development.by/" target="_blank" rel="nofollow">
					<img class="b-logo__img" src="/assets/index2024/img/logo-100.svg" alt="" role="presentation"/>
				</a>
				<a class="b-logo" href="https://a100comfort.by/" target="_blank" rel="nofollow">
					<img class="b-logo__img" src="/assets/index2024/img/logo-100-comfort.svg" alt="" role="presentation"/>
				</a>
			</div>
			<div class="l-footer__logos-r">
				<a class="b-logo" href="https://swd.studio/" target="_blank" rel="nofollow">
					<img class="b-logo__img" src="/assets/index2024/img/logo-swd.svg" alt="" role="presentation"/>
				</a>
			</div>
		</div>
	</div>
</footer>

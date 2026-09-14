<div class="im-popup" id="callback">
	<div class="im-popup-inside">
		<div class="b-popup">
			<a class="b-popup__close">✘</a>
			<div class="b-s-callback__title-wrap">
				<img class="b-s-callback__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation"/>
				<span class="b-title-3 text-dark-green b-s-callback__title"><span class="text-l-green">С удовольствием</span><br> расскажем больше</span>
			</div>
			<form class="b-form b-s-callback__form _form" action="{{ route('index.form', 'callback') }}" data-success_popup="success_request">
				<p class="b-form__top-caption">Заполните форму и мы свяжемся с вами в ближайшее время</p>
				<div class="b-form__grid">
					<div class="b-form__grid-col">
						<input class="b-input" type="text" placeholder="Ваше имя" name="name" required/>
					</div>
					<div class="b-form__grid-col">
						<div class="b-tel" data-js-tel="true">
							<div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
								<div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
								</div>
							</div><input class="b-input b-input_tel" type="text" placeholder="Телефон" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone" required>
						</div>
						<!--<input class="b-input" type="text" placeholder="Телефон" name="phone" data-mask="+375 (99) 999-99-99" required/>-->
					</div>
				</div>
{{--				<div class="b-btns-row b-s-callback__btns">--}}
{{--					<div class="b-radiobox-custom">--}}
{{--						<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_1" name="type" value="Телефон"/>--}}
{{--						<label class="b-radiobox-custom__label" for="cb_p_type_1">Телефон</label>--}}
{{--					</div>--}}
{{--					<div class="b-radiobox-custom">--}}
{{--						<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_2" name="type" value="Telegram"/>--}}
{{--						<label class="b-radiobox-custom__label" for="cb_p_type_2">Telegram</label>--}}
{{--					</div>--}}
{{--					<div class="b-radiobox-custom">--}}
{{--						<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_3" name="type" value="Viber"/>--}}
{{--						<label class="b-radiobox-custom__label" for="cb_p_type_3">Viber</label>--}}
{{--					</div>--}}
{{--				</div>--}}
				<div class="b-form__btm">
					<button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" type="submit">Отправить заявку</button>
					<p class="b-form__caption">Нажимая на кнопку, вы принимаете<br>
						<a href="/pages/usloviya-obrabotki">условия обработки персональных данных</a>
					</p>
				</div>
				<input type="hidden" name="form_name" value="{{ request()->input('form_name', '') }}">
			</form>
		</div>
	</div>
</div>
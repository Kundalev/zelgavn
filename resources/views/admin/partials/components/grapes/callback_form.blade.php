<section class="b-s-callback b-s-callback_bg-dark cut-line-top grapesjs_callback_form" style="background-image: url(/assets/index2024/img/stories.jpg)">
	<div class="b-s-callback__mask"></div>
	<div class="l-container-fix">
		<div class="b-s-callback__title-wrap">
			<img class="b-s-callback__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation">
			<span class="b-title-3 text-dark-green b-s-callback__title b-s-callback__title_grape"><span class="text-l-green">Оставьте свои</span><br>контакты для регистрации</span>
		</div>
		<form class="b-form b-s-callback__form _form" action="{{ route('index.form', 'callback') }}"  data-success_popup="success_request" form_name="Форма записи на презентацию">
			<p class="b-form__top-caption">Заполните форму и выберите предпочтительный способ связи </p>
			<div class="b-form__grid">
				<div class="b-form__grid-col">
					<input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
				</div>
				<div class="b-form__grid-col">
					<input class="b-input" type="text" placeholder="Телефон" data-mask="+375 (99) 999-99-99" inputmode="text" name="phone" data-mask="+375 (99) 999-99-99"/>
				</div>
			</div>
			<div class="b-btns-row b-s-callback__btns">
				<div class="b-radiobox-custom">
					<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_1" name="type" value="Телефон"/>
					<label class="b-radiobox-custom__label" for="cb_p_type_1">Телефон</label>
				</div>
				<div class="b-radiobox-custom">
					<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_2" name="type" value="Telegram"/>
					<label class="b-radiobox-custom__label" for="cb_p_type_2">Telegram</label>
				</div>
				<div class="b-radiobox-custom">
					<input class="b-radiobox-custom__input" type="radio" id="cb_p_type_3" name="type" value="Viber"/>
					<label class="b-radiobox-custom__label" for="cb_p_type_3">Viber</label>
				</div>
			</div>
			<div class="b-form__btm">
				<button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" type="submit">Отправить заявку</button>
				<p class="b-form__caption">Нажимая на кнопку, вы принимаете<br>
					<a href="/pages/usloviya-obrabotki">условия обработки персональных данных</a>
				</p>
			</div>
			<input type="hidden" name="form_name" value="Форма записи на презентацию"/>
		</form>
	</div>
</section>
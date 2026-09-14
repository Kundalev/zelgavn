<div class="message-container {{ (!empty($popup) && $popup == true)? 'message-container__popup-form' : 'message-container__form-block' }}">
	<div class="message-container__text-wrap">
		<p class="message-container__text">Удобно в мессенджере? Пишите, ответим там:</p>
	</div>
	@if($settings->custom_attributes->tg)
		<a href="{{ $settings->custom_attributes->tg }}" class="message-container__btn" rel="nofollow" target="_blank">
			<img src="/assets/index/img/message_tg.svg">
		</a>
	@endif
	@if($settings->custom_attributes->viber)
		<a href="{{ $settings->custom_attributes->viber }}"class="message-container__btn"  rel="nofollow" target="_blank">
			<img src="/assets/index/img/message_viber.svg">
		</a>
	@endif
</div>

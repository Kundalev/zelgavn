<div class="modal fade js-form-modal" id="submit_application" role="dialog">
	<div class="modal-dialog" role="document">
		<form class="modal-content _form" action="{{ route('index.user.request.storeAutoPopup') }}" method="POST">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<svg>
					<use xlink:href="https://zelgavan.by/assets/index/img/vector.svg#close"></use>
				</svg>
			</button>
			<div class="modal__title modal__title_sm">
			@if($settings->custom_attributes->callback_popup_text)
				{!! $settings->custom_attributes->callback_popup_text !!}
			@else
				Остались вопросы?<br/>Оставьте заявку, и мы перезвоним Вам
			@endif
			</div>
			<div class="form-group">
				<input id="call_now" class="styler" name="call_time" type="radio" checked value="1">
				<label for="call_now">Перезвоните мне</label>
			</div>
			<div class="form-group">
				<input id="call_later" class="styler" name="call_time" type="radio" data-show-time="true" value="2">
				<label for="call_later">Или укажите удобное время</label>
			</div>
			<div class="input-wrapper">
				<div class="input-wrapper num--inset input--mask input--mask--required required js-phone">
					<div class="input-country">
						<select class="styler js-value">
							<option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
							<option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
							<option class="no-mask">Другая</option>
						</select>
						<input class="phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
						<input class="input--hidden" name="phone" type="tel">
					</div>
				</div>
			</div>
			<div class="form-group grid-double-row" data-time-container="true" style="display: none;">
				<div class="input-wrapper">
					<select name="date">
						@if($days)
							@foreach($days as $day)
								<option value="{{ $day['value'] }}">{{ $day['title'] }}</option>
							@endforeach
						@endif
					</select>
				</div>
				<div class="input-wrapper">
					<select name="time">
						@if($times)
							@foreach($times as $time)
								<option value="{{ $time['value'] }}">{{ $time['title'] }}</option>
							@endforeach
						@endif
					</select>
				</div>            			
			</div>
			<div class="form-group required--check">
				<input id="test-checkbox" class="styler" name="agree" type="checkbox">
				<label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
			</div>
			<button class="btn-green btn-green_full" type="submit">Заказать звонок</button>
			@include('index.layouts.messengers_promo', ['popup' => true])
		</form>
	</div>
</div>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru" class="">
<head>
    @include('index2024.layouts.meta')
    
    @push('styles')
        @include('index2024.layouts.styles')
    @endpush
    @stack('styles')
    
    @push('heading_scripts')
        @include('index2024.layouts.heading_scripts')
    @endpush
    @stack('heading_scripts')
</head>

<body style="background-image: url(/assets/index2024/img/stories3.jpg); background-repeat:no-repeat; background-size:cover">

		<!-- Google Tag Manager (noscript) -->
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MF6GQ4N"
		height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
		
		{{-- Client-side Roistat --}}
		<script>
		(function(w, d, s, h, id) {
			w.roistatProjectId = id; w.roistatHost = h;
			var p = d.location.protocol == "https:" ? "https://" : "http://";
			var u = /^.*roistat_visit=[^;]+(.*)?$/.test(d.cookie) ? "/dist/module.js" : "/api/site/1.0/"+id+"/init?referrer="+encodeURIComponent(d.location.href);
			var js = d.createElement(s); js.charset="UTF-8"; js.async = 1; js.src = p+h+u; 
			var js2 = d.getElementsByTagName(s)[0]; js2.parentNode.insertBefore(js, js2);
		})(window, document, 'script', 'cloud.roistat.com', 'd2e66c57ce19a2d0a145f8e6fb8b12c8');
		</script>

	<div class="b-s-callback__mask"></div>

		<div style="margin: auto auto">
			<div class="b-s-callback__title-wrap">
				<img class="b-s-callback__title-icon" src="/assets/index2024/img/flower-big.svg" alt="" role="presentation">
				<span class="b-title-3 b-s-callback__title b-s-callback__title_grape"><span>Запишитесь</span><br>на консультацию</span>
			</div>
			<form class="b-form b-s-callback__form _form" action="{{ route('index.form', 'callback') }}"  data-success_popup="success_request" form_name="Форма записи на презентацию">
				<div class="b-form__grid">
					<div class="b-form__grid-col">
						<input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
					</div>
					<div class="b-form__grid-col">
						<div class="b-tel" data-js-tel="true">
							<div class="b-tel-dropdown" data-tel-dropdown="true" aria-expanded="false"><span class="b-tel-dropdown__value" data-tel-dropdown-value="+375">+375</span>
								<div class="b-tel-dropdown__container" data-tel-dropdown-container="true" aria-expanded="false"><span class="b-tel-dropdown__item active" data-input-mask="(99) 999-99-99" data-placeholder="_________" data-max-string="9">+375</span><span class="b-tel-dropdown__item" data-input-mask="(999) 999-99-99" data-placeholder="__________" data-max-string="10">+7</span>
								</div>
							</div><input class="b-input b-input_tel" type="text" placeholder="Телефон" data-mask="(99) 999-99-99" data-input-tel="true" inputmode="text" name="phone" required>
						</div>
					</div>
				</div>
				<!--<div class="b-btns-row b-s-callback__btns">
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
				</div>-->
				<div class="b-form__btm">
					<button class="b-btn b-btn_lg b-btn_lg-pad b-btn_brand snow-bg snow-top-first" type="submit">Отправить заявку</button>
					<p class="b-form__caption">Нажимая на кнопку, вы принимаете<br>
						<a href="/pages/usloviya-obrabotki">условия обработки персональных данных</a>
					</p>
				</div>
				<input type="hidden" name="form_name" value="Форма записи на консультацию (квартира)"/>
			</form>
		</div>



    <a class="b-btn b-btn_scroll-up b-btn_brand" data-scroll-up="true">
        <img src="/assets/index2024/img/arrow-up.svg">
    </a>
    
    <!--@include('index2024.layouts.cookies')-->
		@include('index2024.layouts.popups')
    @include('index2024.layouts.burger')
    
    @push('scripts')
        @include('index2024.layouts.scripts')
    @endpush
    @stack('scripts')

		<script>
			document.addEventListener('DOMContentLoaded', function() {
					const popup = document.getElementById('invitation');
					if (popup) {
							popup.remove();
					}
			});
		</script>
</body>
</html>
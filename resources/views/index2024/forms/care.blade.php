@extends('index2024.layouts.layout', ['body_class' => 'p-floor'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('index') }}
		<h1 class="b-title-big-2 mb-76 text-dark-gray">Обратная связь</h1>
		<form class="b-feedback _form" action="{{ route('index.form', 'care') }}">
			<div class="b-feedback__grid">
				<input class="b-input" type="text" placeholder="Ваше имя" name="name"/>
				<input class="b-input" type="text" placeholder="Телефон" data-mask="+375 (99) 999-99-99" name="phone"/>
				<textarea class="b-textarea" placeholder="Сообщение" rows="8" name="message"></textarea>
			</div>
			<div class="b-feedback__row">
				<div class="b-feedback__left">
					<button class="b-btn b-btn_lg b-btn_dust b-btn_lg-pad b-feedback__submit snow-bg snow-top-first" type="submit">Отправить заявку</button>
				</div>
				<div class="b-feedback__right">
					<div class="b-social b-social_lg">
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
					</div>
				</div>
			</div>
			<p class="zg-marketing-consent-legacy-notice">Данные из формы используются для ответа на вашу заявку. Подробнее — в
				<a href="/pages/usloviya-obrabotki">условиях обработки персональных данных</a>
			</p>
		</form>
	</div>
@endsection
<div class="b-burger-menu__scrolling" data-scrollbar="true" data-toggle-tabs="true">
	<a class="b-burger-menu__title-nav js-act" data-toggle-btn="bm_0">Квартиры</a>
		<div class="b-burger-menu__tab js-act" data-toggle-tab="bm_0">
			<nav class="b-nav-menu">
				<a class="b-nav-menu__item" href="/immovables/1-komnatnye">1-комнатные</a>
				<a class="b-nav-menu__item" href="/immovables/2-komnatnye">2-комнатные</a>
				<a class="b-nav-menu__item" href="/immovables/3-komnatnye">3-комнатные</a>
				<a class="b-nav-menu__item" href="/immovables/4-komnatnye">4-комнатные</a>
				<a class="b-nav-menu__item" href="/immovables/5-komnatnye">5 комнат и более</a>
				<a class="b-nav-menu__item" href="/realty-search?realty_types%5B%5D=any&min_square=0&max_square=999&price_m_min=371724&price_m_max=924626&currency=byn&floors%5B%5D=1&floors%5B%5D=2&floors%5B%5D=3&floors%5B%5D=4&floors%5B%5D=5&floors%5B%5D=6&decorations%5B%5D=any&is_finished=1&window_views%5B%5D=any">готовые квартиры</a>
				
			</nav>
		</div>
	@if($burgerRealtyTypes->isNotEmpty())
		<a class="b-burger-menu__title-nav" data-toggle-btn="bm_1">Форматы</a>
		<div class="b-burger-menu__tab" data-toggle-tab="bm_1">
			<nav class="b-nav-menu">
				@foreach($burgerRealtyTypes as $realtyType) 
					<a class="b-nav-menu__item" href="{{ $realtyType->href }}">{{ $realtyType->title }}</a>
				@endforeach
			</nav>
		</div>
	@endif
	@include('index2024.menus.partials.burger', ['menu' => $menuInfrastructure, 'title' => 'Инфраструктура'])
	@include('index2024.menus.partials.burger', ['menu' => $menuDecoration, 'title' => 'Отделка'])
	@include('index2024.menus.partials.burger', ['menu' => $menuClients, 'title' => 'Клиентам'])
	@include('index2024.menus.partials.burger', ['menu' => $menuNavigations, 'title' => 'Навигация'])

		<div class="b-burger-menu__contacts d-md-none">
			<div class="b-burger-menu__contact-item">
				<span class="b-burger-menu__contact-title">Офис продаж </span>
				<a class="b-burger-menu__contact-link" href="tel:+375293807090">+37529 380 70 90</a>
			</div>
			<div class="b-burger-menu__contact-item"> <span class="b-burger-menu__contact-title">Режим работы</span>
				<p class="b-burger-menu__contact-text">
					Пн-Пт: 09.00 - 20.00<br>
					Сб: 10.00 - 20.00<br>
					Вс: 10.00 - 19.00
				</p>
			</div>
		</div>

</div>
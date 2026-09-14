<div class="l-footer__menu">
	@if($footerRealtyTypes->isNotEmpty())
		<div class="b-footer-menu">
			<span class="b-footer-menu__title">Форматы недвижимости</span>
			@foreach($footerRealtyTypes as $realtyType) 
				<a class="b-footer-menu__link" href="{{ $realtyType->href }}">{{ $realtyType->title }}</a>
			@endforeach
		</div>
	@endif

	@include('index2024.menus.partials.footer', ['footerMenu' => $menuInfrastructure, 'title' => 'Инфраструктура комплекса'])
	@include('index2024.menus.partials.footer', ['footerMenu' => $menuDecoration, 'title' => 'Отделка помещений'])
	@include('index2024.menus.partials.footer', ['footerMenu' => $menuClients, 'title' => 'Информация для клиентов'])
</div>
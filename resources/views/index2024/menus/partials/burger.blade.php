@if($menu->custom_attributes->menu_items)
	<a class="b-burger-menu__title-nav" data-toggle-btn="bm_{{ $menu->id }}">{{ $title }}</a>
	<div class="b-burger-menu__tab" data-toggle-tab="bm_{{ $menu->id }}">
		<nav class="b-nav-menu">
			@foreach($menu->custom_attributes->menu_items as $title => $href)
				<a class="b-nav-menu__item" href="{{ $href }}">{{ $title }}</a>
			@endforeach
		</nav>
	</div>
@endif
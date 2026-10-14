@if($headMenu->custom_attributes->menu_items)
@php
    $menuItems = $headMenu->custom_attributes->menu_items;
    $firstItems = array_slice($menuItems, 0, 4, true);
    $moreItems = array_slice($menuItems, 4, null, true);
@endphp

	<nav class="b-nav">
    	@foreach($firstItems as $title => $href)
           	<div class="b-nav__wrap">
          		<a class="b-nav__item" href="{{ $href }}">{{ $title }}</a>
           	</div>
    	@endforeach
	<!--Дропдаун-->
		<div class="b-nav-drop" data-dropdown="true"><a class="b-nav-drop__text" href="#" data-dropdown-input="true">Ещё</a>
			<div class="b-nav-drop__drop">
			@foreach($moreItems as $title => $href)
				<a class="b-nav-drop__item" href="{{ $href }}">{{ $title }}</a>
			@endforeach
			</div>
		</div>
	</nav>
@endif

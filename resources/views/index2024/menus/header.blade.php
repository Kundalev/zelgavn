@if($headMenu->custom_attributes->menu_items)
	<nav class="b-nav">
		@foreach($headMenu->custom_attributes->menu_items as $title => $href)
			<div class="b-nav__wrap">
				<a class="b-nav__item" href="{{ $href }}">{{ $title }}</a>
			</div>
		@endforeach
	</nav>
@endif
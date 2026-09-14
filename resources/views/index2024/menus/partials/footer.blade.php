@if($footerMenu->custom_attributes->menu_items)
	<div class="b-footer-menu">
		<span class="b-footer-menu__title">{{ $title }}</span>
		@foreach($footerMenu->custom_attributes->menu_items as $title => $href)
			<a class="b-footer-menu__link" href="{{ $href }}">{{ $title }}</a>
		@endforeach
	</div>
@endif
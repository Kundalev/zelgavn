<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="canonical" href="{{ url()->current() }}" />

@if(isset($seo_view) && $seo_view)
	{!! $seo_view !!}
@else
	<title>
		@if(View::hasSection('pageTitle'))
			@yield('pageTitle') | Зеленая гавань
		@else
			Зеленая гавань
		@endif
	</title>
@endif
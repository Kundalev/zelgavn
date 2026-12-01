<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/grid.min.css') }}"/>
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/critical.min.css') }}"/>
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/cookies.css') }}"/>
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/leaflet-gesture-handling.min.css') }}"/>

@if(!empty($_COOKIE['font']))
	<style>
		@font-face {
			font-family: 'TestFont';
			src: url(/assets/index2024/fonts/lack-regular.otf?v=65264393ada9) format("opentype");
			font-weight: 400;
			font-display: swap
		}

		@font-face {
			font-family: 'TestFont';
			src: url(/assets/index2024/fonts/lack-italic.otf?v=4da1c30f9c27) format("opentype");
			font-weight: 400;
			font-style: italic;
			font-display: swap
		}
		html body{
			font-family: TestFont, sans-serif;
		}
	</style>
@endif
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/vendor.min.css') }}"/>
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/common.min.css') }}"/>
<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/debug.css') }}"/>

@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '11-01';
    $end = '02-01';
@endphp

@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
	<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/snow.min.css') }}"/>
	<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/snow-fl.min.css') }}"/>
	<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/main_winter.css') }}"/>
	@if(request()->is('/'))
		<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/preloader.css') }}"/>
	@endif
@endif

<link rel="stylesheet" href="{{ timed_asset('/assets/index2024/css/marketing-consent.css') }}">


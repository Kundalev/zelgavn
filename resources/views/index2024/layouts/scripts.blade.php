@php
    $today = now();
    $currentMonthDay = $today->format('m-d');
    $start = '11-01';
    $end = '02-01';
@endphp

<script src="{{ timed_asset('/assets/index2024/js/vendor.min.js') }}"></script>
<script src="{{ timed_asset('/assets/index2024/js/alerts.js') }}"></script>
<script src="{{ timed_asset('/assets/index2024/js/client.min.js') }}"></script>
<script src="{{ timed_asset('/assets/index2024/js/scripts.js') }}"></script>
<script src="{{ timed_asset('/assets/index2024/js/cookies.js') }}"></script>

<script type="text/plain" data-cookie-category="functional" src="//code.jivosite.com/widget/EASoWztJXy" async></script>


@if(($currentMonthDay >= $start && $currentMonthDay <= '12-31') || ($currentMonthDay >= '01-01' && $currentMonthDay <= $end))
<script src="{{ timed_asset('/assets/index2024/js/Snow.js') }}"></script>
<script src="{{ timed_asset('/assets/index2024/js/main_winter.js') }}"></script>
@if(request()->is('/'))
<script src="{{ timed_asset('/assets/index2024/js/preloader.js') }}"></script>
@endif
@endif


{{--маска для блюра--}}
<svg height="0">
	<filter id="blur">
		<feGaussianBlur stdDeviation="6"></feGaussianBlur>
	</filter>
	<mask id="blur-fade" maskUnits="objectBoundingBox" maskContentUnits="objectBoundingBox">
		<linearGradient id="blur-gradient" gradientUnits="objectBoundingBox" x1="0" y1="1" x2="0" y2="0">
			<stop stop-color="white" stop-opacity="1" offset="0.3"></stop>
			<stop stop-color="white" stop-opacity="0" offset="1"></stop>
		</linearGradient>
		<rect x="0" y="0" width="1" height="1" fill="url(#blur-gradient)"></rect>
	</mask>
</svg>
@include('index2024.partials.marketing-consent')

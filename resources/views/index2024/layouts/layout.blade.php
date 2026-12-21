@php
    $winterMonthDay = now()->format('m-d');
    $isWinterSeason = ($winterMonthDay >= '11-01') || ($winterMonthDay <= '02-01');
@endphp
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru" class="{{ $isWinterSeason ? 'winter' : '' }}">
<head>
    @include('index2024.layouts.meta')
    
    @push('styles')
        @include('index2024.layouts.styles')
    @endpush
    @stack('styles')
    @stack('page_styles')
    
    @push('heading_scripts')
        @include('index2024.layouts.heading_scripts')
    @endpush
    @stack('heading_scripts')
</head>

<body class="{{ $body_class }}">
@if($isWinterSeason && request()->is('/'))
    @include('index2024.partials.preloader')
@endif
{{--	@if(!empty($_COOKIE['ACCEPT_COOKIES_ANALIT']))--}}
		<!-- Google Tag Manager (noscript) -->
		
		
		{{-- Client-side Roistat --}}
		<script type="text/plain" data-cookie-category="analytics">
		(function(w, d, s, h, id) {
			w.roistatProjectId = id; w.roistatHost = h;
			var p = d.location.protocol == "https:" ? "https://" : "http://";
			var u = /^.*roistat_visit=[^;]+(.*)?$/.test(d.cookie) ? "/dist/module.js" : "/api/site/1.0/"+id+"/init?referrer="+encodeURIComponent(d.location.href);
			var js = d.createElement(s); js.charset="UTF-8"; js.async = 1; js.src = p+h+u; 
			var js2 = d.getElementsByTagName(s)[0]; js2.parentNode.insertBefore(js, js2);
		})(window, document, 'script', 'cloud.roistat.com', 'd2e66c57ce19a2d0a145f8e6fb8b12c8');
		</script>
{{--	@endif--}}

    @include('index2024.layouts.header')
    
    <div class="l-common-wrap">
        @yield('content')
    </div>

    <a class="b-btn b-btn_scroll-up b-btn_brand" data-scroll-up="true">
        <img src="/assets/index2024/img/arrow-up.svg">
    </a>
    
    @include('index2024.layouts.cookies')
    @include('index2024.layouts.popups')
    @include('index2024.layouts.footer')
    @include('index2024.layouts.burger')
    
    @push('scripts')
        @include('index2024.layouts.scripts')
    @endpush
    @stack('scripts')
    @stack('page_scripts')
</body>
</html>
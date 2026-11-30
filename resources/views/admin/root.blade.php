<html lang="ru" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Language" content="en" />
    <meta name="msapplication-TileColor" content="#2d89ef">
    <meta name="theme-color" content="#4188c9">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon"/>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />

    <title>@stack('title') | {{ config('admin.title') }}</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300i,400,400i,500,500i,600,600i,700,700i&amp;subset=latin-ext">
     @push('styles')
    	<link href="{{ timed_asset('/assets/admin/css/app.css') }}" rel="stylesheet" />
    	<link href="{{ timed_asset('/assets/admin/css/autoComplete.css') }}" rel="stylesheet" />
	<link href="{{ timed_asset('/assets/admin/css/custom.css') }}" rel="stylesheet" />
	@if(config('window_orientation_lab.enabled'))
		<link href="{{ timed_asset('/assets/admin/css/window-orientation-lab-house-svg.css') }}" rel="stylesheet" />
	@endif
	@endpush
    @stack('styles')
    <style>
        .image-mapper-svg {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            height: 100%;
            width: 100%;
        }

        .image-mapper {
            position: relative;
        }
    </style>
</head>
<body class="@stack('body-class')">
<div class="page">
    @yield('layout')
</div>
@stack('modals')
@push('scripts')
	<script src="{{ timed_asset('assets/admin/js/app.js') }}"></script>
	<script src="{{ timed_asset('assets/admin/js/autoComplete.min.js') }}"></script>
	<script src="{{ timed_asset('assets/admin/js/custom.js') }}"></script>
	@if(config('window_orientation_lab.enabled'))
		<script src="{{ timed_asset('assets/admin/js/window-orientation-lab-house-svg.js') }}"></script>
	@endif
	@if(config('windows.enabled', true))
		<script src="{{ timed_asset('assets/admin/js/windows-admin.js') }}"></script>
	@endif
@endpush
@stack('scripts')

</body>
</html>

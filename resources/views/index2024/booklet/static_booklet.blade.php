<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		
		<base href="https://zelgavan.by" />
		<style>
			{!! file_get_contents(public_path('assets/index2024/css/grid.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/critical.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/cookies.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/leaflet-gesture-handling.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/vendor.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/common.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/debug.css')) !!}
		</style>
	</head>

	<body class="p-booklet--pdf">
		@include('index2024.booklet.booklet_2')
		@if(isset($images['floorImage']))
			@include('index2024.booklet.booklet_3')
		@endif
		@include('index2024.booklet.booklet_4')
        @include('index2024.booklet.booklet_4_1')
		@include('index2024.booklet.booklet_5')
        @include('index2024.booklet.booklet_5_1')

        @if($apartment->apartmentDecorations->isNotEmpty() && $apartment->apartmentDecorations[0]->id != 1)
			@include('index2024.booklet.booklet_6')
		@endif
		@if(isset($purchaseTermsShort['rassrochka'], $purchaseTermsShort['credits'], $purchaseTermsShort['realt']))
			@include('index2024.booklet.booklet_7')
		@endif
		@include('index2024.booklet.booklet_8')
	</body>

	

	<script>
		{!! file_get_contents(public_path('assets/index2024/js/vendor.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/alerts.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/client.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/scripts.js')) !!}
	</script>
</html>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		
		<base href="https://zelgavan.by" />
		<style>
			{!! file_get_contents(public_path('assets/index2024/css/grid.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/critical.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/cookies.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/vendor.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/common.min.css')) !!}
			{!! file_get_contents(public_path('assets/index2024/css/debug.css')) !!}
		</style>
	</head>

	<body class="p-booklet--pdf">
		@include('index2024.booklet.booklet_1')
	</body>

	

	<script>
		{!! file_get_contents(public_path('assets/index2024/js/vendor.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/alerts.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/client.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/scripts.js')) !!}
	</script>
</html>

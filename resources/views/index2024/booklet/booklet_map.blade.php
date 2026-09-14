<!-- <!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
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

    <section class="b-s-plan-map" data-plan-map="true">
        <div class="b-map-inner" id="plan-map" data-img-path="/assets/map"></div>
    </section>	

	<script>
		{!! file_get_contents(public_path('assets/index2024/js/vendor.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/alerts.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/client.min.js')) !!}
		{!! file_get_contents(public_path('assets/index2024/js/scripts.js')) !!}
	</script>

    <script>
        var quartersData = JSON.parse(@json($quartersDataJson));
        var pointsData = JSON.parse(@json($mapPointsDataJson));
    </script>

    <script>
// Ждём события load + даём дополнительное время
window.addEventListener('load', function () {
    setTimeout(function () {
        // Ищем экземпляр карты
        let map = null;

        // Вариант 1 — самый распространённый
        if (window.map && typeof window.map.invalidateSize === 'function') {
            map = window.map;
        }
        // Вариант 2 — карта привязана к контейнеру
        else if (document.getElementById('plan-map')?._leaflet_map) {
            map = document.getElementById('plan-map')._leaflet_map;
        }

        if (map) {
            // Самое важное — пересчитать размеры и перерисовать
            map.invalidateSize({ animate: false, pan: false });

            // Перерисовываем все тайловые слои
            map.eachLayer(function (layer) {
                if (layer instanceof L.TileLayer || layer instanceof L.GridLayer) {
                    layer.redraw();
                }
            });

            // Дополнительно — принудительно обновляем вид
            map.setView(map.getCenter(), map.getZoom());

            // Сигнал, что карта готова
            window.__mapIsReadyForScreenshot = true;
            console.log('[screenshot] карта принудительно перерисована');
        } else {
            console.warn('[screenshot] экземпляр карты не найден');
        }
    }, 1800); // 1.8 секунды после load — часто оптимально
});
</script>
</html> -->

<h1>картинка</h1>

<img src="https://zelgavan.by/assets/index2024/img/360.svg" alt="">
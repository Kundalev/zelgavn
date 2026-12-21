<section class="b-contacts-directions" id="how-to-get" data-contacts-directions>
	<div class="l-container-fix">
		<span class="b-title-3 b-title-3_content-sm text-dark-gray">Как добраться</span>
		<p class="b-contacts-directions__intro">
			Постройте маршрут от вашего местоположения, изучите подробную схему проезда или откройте актуальное расписание общественного транспорта.
		</p>

		<div class="b-contacts-directions__layout">
			<div class="b-contacts-directions__nav">
				<div class="b-contacts-directions__tabs" role="tablist" aria-label="Варианты маршрута">
					<button class="b-contacts-directions__tab is-active" type="button" role="tab" aria-selected="true" data-directions-tab data-target="route">
						<span class="b-contacts-directions__tab-title">Построить маршрут</span>
						<span class="b-contacts-directions__tab-caption">2ГИС, Google и Яндекс</span>
					</button>
					<button class="b-contacts-directions__tab" type="button" role="tab" aria-selected="false" data-directions-tab data-target="details">
						<span class="b-contacts-directions__tab-title">Подробный маршрут</span>
						<span class="b-contacts-directions__tab-caption">Общая схема и две остановки</span>
					</button>
					<button class="b-contacts-directions__tab" type="button" role="tab" aria-selected="false" data-directions-tab data-target="schedule">
						<span class="b-contacts-directions__tab-title">Расписание транспорта</span>
						<span class="b-contacts-directions__tab-caption">Маршрутное такси и автобус</span>
					</button>
				</div>
				<a class="b-contacts-directions__map-link" href="#contacts-map">
					<span>Офис на карте</span>
					<span aria-hidden="true">↓</span>
				</a>
			</div>

			<div class="b-contacts-directions__stage">
				<div class="b-contacts-directions__panel" role="tabpanel" data-directions-panel data-panel="route">
					<div class="b-contacts-directions__panel-head">
						<div>
							<span class="b-contacts-directions__panel-title">Маршрут до Зеленой гавани</span>
							<p class="b-contacts-directions__panel-text">Выберите удобный сервис — маршрут откроется от вашего местоположения до офиса продаж.</p>
						</div>
						<span class="b-contacts-directions__badge">Онлайн</span>
					</div>
					<div class="b-contacts-directions__route">
						<div class="b-contacts-directions__route-card">
							<span class="b-contacts-directions__route-icon" aria-hidden="true">⌖</span>
							<span class="b-contacts-directions__route-title">Построить маршрут</span>
							<p class="b-contacts-directions__route-text">Откройте маршрут на общественном транспорте в привычном картографическом сервисе.</p>
							<div class="b-contacts-directions__actions">
								<a class="b-btn b-btn_lg b-btn_dust" href="https://2gis.by/minsk/directions/tab/bus/points/%7C27.7419323%2C53.8927333%3B70030076194802854" target="_blank" rel="noopener" data-transit-provider="2gis">Открыть в 2ГИС</a>
								<a class="b-btn b-btn_lg b-btn_transparent" href="https://www.google.com/maps/dir/?api=1&amp;destination=53.8927333%2C27.7419323&amp;travelmode=transit" target="_blank" rel="noopener" data-transit-provider="google">Google Maps</a>
								<a class="b-btn b-btn_lg b-btn_transparent" href="https://yandex.by/maps/?rtext=~53.8927333%2C27.7419323&amp;rtt=mt" target="_blank" rel="noopener" data-transit-provider="yandex">Яндекс Карты</a>
							</div>
						</div>
					</div>
				</div>

				<div class="b-contacts-directions__panel" role="tabpanel" data-directions-panel data-panel="details" hidden>
					<div class="b-contacts-directions__panel-head">
						<div>
							<span class="b-contacts-directions__panel-title">Подробный маршрут</span>
							<p class="b-contacts-directions__panel-text">Выберите общую схему маршрута или расположение остановки у нужной станции метро.</p>
						</div>
						<span class="b-contacts-directions__badge">3 схемы</span>
					</div>
					<div data-directions-images>
						<div class="b-contacts-directions__subtabs">
							<button class="b-contacts-directions__subtab is-active" type="button" aria-pressed="true" data-image="/assets/index2024/img/contacts-directions/route-scheme.png" data-alt="Общая схема маршрута до Зеленой гавани">Общий маршрут</button>
							<button class="b-contacts-directions__subtab" type="button" aria-pressed="false" data-image="/assets/index2024/img/contacts-directions/stop-vostok.png" data-alt="Остановка маршрутного такси у станции метро Восток">ст. м. Восток</button>
							<button class="b-contacts-directions__subtab" type="button" aria-pressed="false" data-image="/assets/index2024/img/contacts-directions/stop-mogilevskaya.png" data-alt="Остановка маршрутного такси у станции метро Могилёвская">ст. м. Могилёвская</button>
						</div>
						<div class="b-contacts-directions__image-wrap">
							<a class="b-contacts-directions__image-link" href="/assets/index2024/img/contacts-directions/route-scheme.png" data-fancybox="contacts-directions-route" data-directions-image-link>
								<img class="b-contacts-directions__image" src="/assets/index2024/img/contacts-directions/route-scheme.png" alt="Общая схема маршрута до Зеленой гавани" loading="lazy" data-directions-image>
								<span class="b-contacts-directions__zoom-hint">Нажмите, чтобы увеличить</span>
							</a>
						</div>
					</div>
				</div>

				<div class="b-contacts-directions__panel" role="tabpanel" data-directions-panel data-panel="schedule" hidden>
					<div class="b-contacts-directions__panel-head">
						<div>
							<span class="b-contacts-directions__panel-title">Расписание транспорта</span>
							<p class="b-contacts-directions__panel-text">Расписание маршрутного такси и автобуса, описание маршрута и расположение остановок.</p>
						</div>
						<span class="b-contacts-directions__badge">Актуально</span>
					</div>
					<div class="b-contacts-directions__schedule">
						<a class="b-contacts-directions__image-link" href="/assets/index2024/img/contacts-directions/schedule.jpg?v=ac0c9543" data-fancybox="contacts-directions-schedule">
							<img class="b-contacts-directions__schedule-image" src="/assets/index2024/img/contacts-directions/schedule.jpg?v=ac0c9543" alt="Расписание маршрутного такси" loading="lazy">
							<span class="b-contacts-directions__zoom-hint">Нажмите, чтобы увеличить</span>
						</a>
						<div>
							<span class="b-contacts-directions__schedule-title">Маршрутное такси и автобус</span>
							<p class="b-contacts-directions__schedule-text">Откройте страницу с полным расписанием и дополнительной информацией о маршруте.</p>
							<a class="b-btn b-btn_lg b-btn_dust" href="/news/marshrutnoe-taksi-v-zelenuyu-gavan">Открыть расписание</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

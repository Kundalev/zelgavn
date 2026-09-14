<div class="modal fade" id="modal-property-menu" role="dialog" data-backdrop="false">
	<div class="modal-dialog" role="dialog">
		<div class="modal-property-content">
			<div class="modal-property-content__left">
				<div class="modal-property-content__left-row">
					<a href="/pages/3-d-tour" class="property-sidebar-link">
						<span class="property-sidebar-link__content-wrap">
							<span class="property-sidebar-link__title">3D Тур</span>
							<img class="property-sidebar-link__img" src="{{ asset('/assets/index/img/3dtour-menu.jpg') }}" />
						</span>
					</a>
				</div>
				<div class="modal-property-content__left-row">
					<a href="/gen-plan/facade/genplan" class="property-sidebar-link">
						<span class="property-sidebar-link__content-wrap">
							<span class="property-sidebar-link__title">Генплан</span>
							<img class="property-sidebar-link__img" src="{{ asset('/assets/index/img/gen-plan-menu.jpg') }}" />
						</span>
					</a>
				</div>
				<div class="modal-property-content__left-row">
					<a href="/360/" class="property-sidebar-link">
						<span class="property-sidebar-link__content-wrap">
							<span class="property-sidebar-link__title">Панорама 360°</span>
							<img class="property-sidebar-link__img" src="{{ asset('/assets/index/img/360-menu.jpg') }}" />
						</span>
					</a>
				</div>
			</div>
			<div class="modal-property-content__right">
				<div class="modal-property-content__right-row modal-property-content__right-row_top-menu">
					
					@if(!$realtyTypes->isEmpty())
						<div class="modal-property-content__right-row-inner-l">
							<span class="modal-property-content__title">Недвижимость</span>
							<a data-toggle-link="true" class="modal-property-content__toggle-title">
								<span>Недвижимость</span>
								<svg class="modal-property-content__toggle-title-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10.862 6.19531L7.99998 9.05731L5.13798 6.19531L4.19531 7.13798L7.99998 10.9426L11.8046 7.13798L10.862 6.19531Z" fill="white"/>
								</svg>
							</a>
							<div data-toggle-content="true" class="toggle-content">
								<div class="property-modal-menu">
									@foreach($realtyTypes as $realtyType)
										<a href="{{ $realtyType->href }}" class="property-modal-menu__item {{ (($realtyType->id == 16 && request()->is('parking-lots*')) || (request()->is('realty-type/'.$realtyType->slug.'*'))) ? 'active' : '' }}">
											<img src="{{ optional($realtyType->mainImage)->getUrl('menu') }}" class="property-modal-menu__item-img">
											<div class="property-modal-menu__item-content">
												<span class="property-modal-menu__item-number">{{ str_pad($loop->index+1,2,"0",STR_PAD_LEFT) }}</span>
												<span class="property-modal-menu__item-text">{{ $realtyType->title }} @if($realtyType->custom_attributes->square_value)<br/><span class="property-modal-menu__item-text-price">({{ $realtyType->custom_attributes->square_value }})</span>@endif</span>
											</div>
										</a>
									@endforeach
								</div>
							</div>
						</div>
					@endif
					
					<div class="modal-property-content__right-row-inner-r">
						<div class="modal-property-content__menu-separate">
							@if($dropMenu1->custom_attributes->menu_items)
								<a data-toggle-link="true" class="modal-property-content__toggle-title">
									<span>Подбор квартиры</span>
									<svg class="modal-property-content__toggle-title-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M10.862 6.19531L7.99998 9.05731L5.13798 6.19531L4.19531 7.13798L7.99998 10.9426L11.8046 7.13798L10.862 6.19531Z" fill="white"/>
									</svg>
								</a>
								<div data-toggle-content="true" class="toggle-content">
									<nav class="modal-menu">
										@foreach($dropMenu1->custom_attributes->menu_items as $text => $link)
											<a href="{{ $link }}" class="modal-menu__link">
												<span class="modal-menu__link-text">{{ $text }} 
												@if($text == 'Квартиры в продаже')
													<sup class="modal-menu__counter">{{ $apartmentsSellingCt }}</sup>
												@endif
												</span>
											</a>
										@endforeach
                                        <a data-toggle-link="true" class="modal-property-content__toggle-title">
                                            <span>Конструктор отделки</span>
                                            <svg class="modal-property-content__toggle-title-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M10.862 6.19531L7.99998 9.05731L5.13798 6.19531L4.19531 7.13798L7.99998 10.9426L11.8046 7.13798L10.862 6.19531Z" fill="white"/>
                                            </svg>
                                        </a>
                                        <div data-toggle-content="true" class="toggle-content">
                                          
											<a rel="nofollow" target="_blank" href="https://konstruktorall.zelgavan.by/" class="modal-menu__link">
                                                    <span class="modal-menu__link-text">Конструктор Lagom</span>
                                            </a>
											<a rel="nofollow" target="_blank" href="https://online.zelgavan.by/white_box_new" class="modal-menu__link">
                                                    <span class="modal-menu__link-text">Отделка White Box</span>
                                            </a>
                                        </div>
									</nav>
									@if($dropMenu2->custom_attributes->menu_items)
										<nav class="modal-menu">
											@foreach($dropMenu2->custom_attributes->menu_items as $text => $link)
												<a href="{{ $link }}" class="modal-menu__link">
													<span class="modal-menu__link-text">{{ $text }}</span>
												</a>
											@endforeach
										</nav>
									@endif
								</div>
							@endif
						</div>
					</div>
					
					
					<div class="modal-property-content__right-row-inner-l">
							<span class="modal-property-content__title">Инфраструктура</span>
							<a data-toggle-link="true" class="modal-property-content__toggle-title">
								<span>Инфраструктура</span>
								<svg class="modal-property-content__toggle-title-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10.862 6.19531L7.99998 9.05731L5.13798 6.19531L4.19531 7.13798L7.99998 10.9426L11.8046 7.13798L10.862 6.19531Z" fill="white"/>
								</svg>
							</a>
						<div data-toggle-content="true" class="toggle-content">
							<nav class="modal-menu">
                                            <a rel="nofollow" target="_blank" href="/gen-plan/facade/genplan" class="modal-menu__link">
                                                    <span class="modal-menu__link-text">Генплан</span>
                                            </a>
                                            <a rel="nofollow" target="_blank" href="/infrastructure" class="modal-menu__link">
                                                    <span class="modal-menu__link-text">Инфраструктура</span>
                                            </a>
                                        </div>
							</nav>
						</div>
				</div>
				<div class="modal-property-content__right-row modal-property-content__right-row_menu">
					<div class="modal-property-content__right-row-inner-l">
						<nav class="modal-small-menu">
							<a href="/pages/3-d-tour" class="modal-small-menu__item">
								<img src="/img/mdi_3d.svg" class="modal-small-menu__item-icon">
								<span class="modal-small-menu__item-text">3D Тур</span>
							</a>
							<a href="/360/" class="modal-small-menu__item">
								<img src="/img/mdi_panorama.svg" class="modal-small-menu__item-icon">
								<span class="modal-small-menu__item-text">Панорама 360°</span>
							</a>
							@if($excursionLink)
								<a href="{{ $excursionLink }}" class="modal-small-menu__item">
									<img src="/img/mdi_scooter.svg" class="modal-small-menu__item-icon">
									<span class="modal-small-menu__item-text">Экскурсия</span>
								</a>
							@endif
						</nav>
					</div>
					
					<div class="modal-property-content__right-row-inner-r">
						<div class="modal-contacts">
							<div class="modal-contacts__item">
								<span class="modal-contacts__title">Телефон</span>
								<span class="modal-contacts__text"><a href="{{ 'tel:' . $settings->custom_attributes->phone_clear }}">{{ $settings->custom_attributes->phone }}</a></span>
							</div>
							<!-- <div class="modal-contacts__item">
								<span class="modal-contacts__title">Почта</span>
								<span class="modal-contacts__text"><a href="{{ 'mailto:' . $settings->custom_attributes->email }}">{{ $settings->custom_attributes->email }}</a></span>
							</div> -->
							<div class="modal-contacts__item">
								<span class="modal-contacts__title">Офис продаж</span>
								<span class="modal-contacts__text">{{ $settings->custom_attributes->sales_office }}</span>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-property-content__right-row modal-property-content__right-row_bottom">
					<div class="modal-property-content__right-row-inner-l">
		   
						<div class="modal-social">
							<a href="https://www.facebook.com/Квартал-Зеленая-Гавань-1923343714388736" class="modal-social__link" target="_blank" rel="nofollow">
								<img src="/img/sb_fb.svg">
							</a>
{{--						<a href="#" class="modal-social__link" target="_blank" rel="nofollow">--}}
{{--							<img src="/img/sb_vk.svg">--}}
{{--						</a>--}}
							<a href="https://www.instagram.com/zelgavan/" class="modal-social__link" target="_blank" rel="nofollow">
								<img src="/img/sb_insta.svg">
							</a>
							<a href="https://www.youtube.com/channel/UCiuOCsIGqJvSvPkmEp6zFNw?view_as=subscriber" class="modal-social__link" target="_blank" rel="nofollow">
								<img src="/img/sb_yt.svg">
							</a>
						</div>
					</div>
					<div class="modal-property-content__right-row-inner-r">
						<div class="brand-text-icon">
							<img src="/img/brand-logo.svg" class="brand-text-icon__icon">
							<span class="brand-text-icon__text">УНП 691797838.</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@extends('index2024.layouts.layout', ['body_class' => 'p-article p-infrastructure'])

@section('content')
	<div class="l-container-fix-r mb-24">
		{{ Breadcrumbs::render('pages.infrastructure') }}
		<div class="b-top-group">
			<h1 class="b-title-big-2 b-title-big-2_inner-item text-dust" style="hyphens: auto;">{!! $article->custom_attributes->title !!}</h1>
		</div>

	</div>
			<div class="b-btns-nav">
        <div class="l-container-fix">
          <div class="b-btns-nav__desktop" data-category-container="desktop">
            
          </div>
          <div class="b-btns-nav__mobile">
						<!-- Дропдаун категорий -->
						<div class="b-dropdown" data-infra-dropdown="categories">
							<div class="b-dropdown__input" data-infra-dropdown-input="true">
								<span class="b-dropdown__input-text"
											data-infra-dropdown-text="true"
											data-value="all"
											data-count="215">Все заведения (215)</span>
							</div>
							<div class="b-dropdown__container" data-infra-dropdown-container="true">

							</div>
						</div>
						
						<!--<div class="b-dropdown" data-dropdown="status">
								<div class="b-dropdown__input" data-dropdown-input="true">
										<span class="b-dropdown__input-text" 
													data-dropdown-input-text="true" 
													data-value="working">Уже работают</span>
								</div>
								<div class="b-dropdown__container">
								</div>
						</div>-->
						
						<div class="b-btns-nav__btns-wrap">
								<button class="b-btns-nav__btn-nav b-btns-nav__btn-nav_green" 
												data-tab-btn="map" 
												data-tab-btn-active="true">Карта</button>
								<button class="b-btns-nav__btn-nav b-btns-nav__btn-nav_green" 
												data-tab-btn="list">Список</button>
						</div>
					</div>
        </div>
        <section class="b-s-infrastructure-map" data-tab-panel="map">
         <div class="b-map-inner" id="infrastructure-map" data-img-path="/assets/map"></div>
          <div class="b-map-navigation">
            <div class="b-map-navigation__content">
              <div class="b-map-navigation__top">
                <!--<div class="b-dropdown" data-dropdown="navigation">
                  <div class="b-dropdown__input" data-dropdown-input="navigation"><span class="b-dropdown__input-text" data-dropdown-input-text="true">Уже работают</span>
                  </div>
                  <div class="b-dropdown__container"><a class="b-dropdown__link" data-dropdown-link="true">Link one</a><a class="b-dropdown__link" data-dropdown-link="true">Link two</a><a class="b-dropdown__link" data-dropdown-link="true">Link three</a>
                  </div>
                </div>-->
              </div>
              <div class="b-map-navigation__bottom" data-cards-container="map">
                <!--<div class="b-obj-item">
                  <div class="b-obj-item__img-wrap"><img class="b-obj-item__img" src="https://placehold.co/96x96" alt="" role="presentation"/>
                    <div class="b-obj-item__img-label"><img class="b-obj-item__icon" src="https://placehold.co/20x20" alt="" role="presentation"/>
                    </div>
                  </div>
                  <div class="b-obj-item__content">
                    <div class="b-obj-item__content-top"><span class="b-obj-item__title">Ресторан "Il Forno"</span><span class="b-obj-item__text">ул. Северная, 12</span>
                    </div>
                    <div class="b-obj-item__content-bottom"><span class="b-obj-item__text">Пн-пт: 09.00 - 20.00</span><span class="b-obj-item__text">Сб-вс: 10.00 - 20.00</span>
                    </div>
                  </div>
                </div>-->
              </div>
            </div>
          </div>
        </section>
        <div class="b-mobile-list" data-tab-panel="list">
          <div class="l-container-fix" data-cards-container="list">

            <!--<div class="b-obj-item">
              <div class="b-obj-item__img-wrap"><img class="b-obj-item__img" src="https://placehold.co/96x96" alt="" role="presentation"/>
                <div class="b-obj-item__img-label"><img class="b-obj-item__icon" src="https://placehold.co/20x20" alt="" role="presentation"/>
                </div>
              </div>
              <div class="b-obj-item__content">
                <div class="b-obj-item__content-top"><span class="b-obj-item__title">Ресторан "Il Forno"</span><span class="b-obj-item__text">ул. Северная, 12</span>
                </div>
                <div class="b-obj-item__content-bottom"><span class="b-obj-item__text">Пн-пт: 09.00 - 20.00</span><span class="b-obj-item__text">Сб-вс: 10.00 - 20.00</span>
                </div>
              </div>
            </div>-->

          </div>
        </div>
      </div>
    <!--<section class="b-s-infrastructure-map">
			<button class="b-btn-circle b-btn-circle_md b-btn-circle_l-beige b-s-plan-map__back" data-back="true">
				<img class="b-btn-circle__icon" src="/assets/index2024/img/arr-l-dust.svg" />
			</button>
			<div class="b-map-inner" id="infrastructure-map" data-img-path="/assets/map"></div>
			<div class="custom-zoomist-zoomer">
				<button class="custom-zoomer-out" data-zoom-out="true">
					<svg class="icon icon-minus ">
						<use xlink:href="/assets/index2024/img/sprite.svg#minus"></use>
					</svg>
				</button>
				<button class="custom-zoomer-in" data-zoom-in="true">
					<svg class="icon icon-plus ">
						<use xlink:href="/assets/index2024/img/sprite.svg#plus"></use>
					</svg>
				</button>
			</div>
		</section>-->

		  <section class="b-calendar cut-line-bottom-left">
        <div class="l-container-fix">
          <div class="b-calendar__head"><span class="b-title-big-2 b-title-big-2_inner-item text-dust"><span class="text-dark-gray">Календарь </span>событий <br><span class="text-dark-gray">Зеленой гавани</span></span>
          </div>
          <div class="b-calendar__calendar-wrapper">
            <div class="b-calendar__calendar-header"><span class="b-calendar__month-title">Февраль</span>
              <div class="b-calendar__nav-buttons">
                <button class="b-calendar__nav-btn" id="prevMonthBtn"><svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_3548_28920)">
									<path d="M0.799719 4.99997C0.799719 4.82075 0.868149 4.64156 1.00472 4.50492L5.30454 0.205142C5.57806 -0.0683801 6.02153 -0.0683801 6.29494 0.205142C6.56835 0.478553 6.56835 0.921933 6.29494 1.19548L2.49022 4.99997L6.29481 8.80449C6.56822 9.07801 6.56822 9.52135 6.29481 9.79474C6.0214 10.0684 5.57793 10.0684 5.30441 9.79474L1.00459 5.49503C0.867994 5.35833 0.799719 5.17913 0.799719 4.99997Z" fill="#8E9C74" />
									</g>
									<defs>
									<clipPath id="clip0_3548_28920">
									<rect width="10" height="10" fill="white" transform="translate(10) rotate(90)" />
									</clipPath>
									</defs>
									</svg>
                </button>
                <button class="b-calendar__nav-btn" id="nextMonthBtn"><svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
									<g clip-path="url(#clip0_3548_28905)">
									<path d="M9.20028 5.00003C9.20028 5.17925 9.13185 5.35845 8.99528 5.49508L4.69546 9.79486C4.42194 10.0684 3.97847 10.0684 3.70506 9.79486C3.43165 9.52145 3.43165 9.07807 3.70506 8.80452L7.50978 5.00003L3.70519 1.19551C3.43178 0.921988 3.43178 0.478652 3.70519 0.205263C3.9786 -0.0683914 4.42207 -0.0683914 4.69559 0.205263L8.99541 4.50497C9.13201 4.64168 9.20028 4.82087 9.20028 5.00003Z" fill="#8E9C74" />
									</g>
									<defs>
									<clipPath id="clip0_3548_28905">
									<rect width="10" height="10" fill="white" transform="translate(4.37114e-07 10) rotate(-90)" />
									</clipPath>
									</defs>
									</svg>
                </button>
              </div>
            </div>
            <div class="b-calendar__dates">
              <div class="b-calendar__calendar-grid" id="calendarGrid">
              </div>
            </div>
          </div>
          <div class="b-calendar__events-section">
            <div class="b-calendar__events-slider-container" id="sliderContainer">
              <div class="b-calendar__events-slider" id="eventsSlider">
              </div>
            </div>
          </div>
        </div>
      </section>
		

	<!--<div class="l-container-fix-r mb-24">
		@if($categories->isNotEmpty())
			<div class="b-side-categories-grid" data-tabs="true">
				<div class="b-side-categories-grid__side">
					<div class="b-category-links">
						@foreach($categories as $category) 
							<div class="b-category-links__wrap">
								<a class="b-link-icon {{ $loop->first ? 'js-act' : '' }}" data-tab-link="cat_{{ $category->id }}">
									<img class="b-link-icon__icon" src="/assets/index2024/img/link-icon.svg" alt="" role="presentation"/>
									<span>{{ $category->title }}</span>
								</a>
							</div>
						@endforeach
					</div>
				</div>
				<div class="b-side-categories-grid__content">
					@foreach($categories as $category) 
						<div class="b-side-categories-grid__content-inner {{ $loop->first ? 'js-act' : '' }}" data-tab-panel="cat_{{ $category->id }}">
							<div class="l-inner-full-container" data-inner-full-container="true">
								<div class="b-carousel-infrast" data-infrast-carousel="true" data-timeout="15000">
									@if($category->infrastructureItems->isNotEmpty())
										@foreach($category->infrastructureItems as $it) 
											<div class="b-carousel-infrast__col">
												<div class="b-infrast-card">
													<div class="b-infrast-card__slider-wrap">
														@if($it->link)
														<a href="{{ $it->link }}" class="b-infrast-card__img-wrap" data-inner-infrast="true">
															@if($it->sliderImages->isNotEmpty())
																@foreach($it->sliderImages as $image) 
																	<img class="b-infrast-card__img" src="{{ optional($image)->getUrl('slider', $it) }}" alt="" role="presentation"/>
																@endforeach
															@endif
														</a>
														@else
														<div class="b-infrast-card__img-wrap" data-inner-infrast="true">
															@if($it->sliderImages->isNotEmpty())
																@foreach($it->sliderImages as $image)
																	<img class="b-infrast-card__img" src="{{ optional($image)->getUrl('slider', $it) }}" alt="" role="presentation"/>
																@endforeach
															@endif
														</div>
														@endif
													</div>
													<div class="b-infrast-card__content">
														<div class="b-infrast-card__row">
															<span class="b-infrast-card__caption">{{ $it->title }}</span>
															@if($it->link)
															<a href="{{ $it->link }}" class="b-btn-arr">
																<img class="b-btn-arr__icon" src="/assets/index2024/img/arr-b-dust.svg"/>
															</a>
															@else
															<span class="b-btn-arr">
																<img class="b-btn-arr__icon" src="/assets/index2024/img/arr-b-dust.svg" />
															</span>
															@endif
														</div>
														<div class="b-infrast-card__text">
															<p>{{ $it->description }}</p>
														</div>
														@if($it->link)
															<a class="b-link-more" href="{{ $it->link }}">Подробнее</a>
														@endif
													</div>
												</div>
											</div>
										@endforeach
									@endif
								</div>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		@endif
	</div>
	@if(optional($article->custom_attributes)->stats->isNotEmpty())
		<div class="b-comfort-life cut-line-top cut-line-bottom-left">
			<img class="b-comfort-life__pattern" src="/assets/index2024/img/side-double-pattern.svg" alt="" role="presentation"/>
			<div class="l-container-fix">
				<div class="b-comfort-life__container">
					<div class="b-comfort-life__title-wrap">
						<span class="b-title-big-2 b-title-big-2_inner-item text-dust-beige">{!! $article->custom_attributes->stats_title !!}</span>
					</div>
					<div class="b-comfort-adv">
						@foreach($article->custom_attributes->stats as $stat) 
							<div class="b-comfort-adv__item">
								<img class="b-comfort-adv__icon" src="/assets/index2024/img/comfort-logo.svg" alt="" role="presentation"/>
								<span class="b-title-3 b-comfort-adv__title">{{ $stat['value'] ?? '' }}</span>
								<div class="b-comfort-adv__text">
									<p>{{ $stat['title'] ?? '' }}</p>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	@endif -->
		
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection

@prepend('scripts')
            <script>
				var InfrastructurePointsData = JSON.parse(@json($mapPointsDataJson));
				var InfrastructureFilterData = JSON.parse(@json($filtersJson ?? '[]'));
				var InfrastructureCategoryData = JSON.parse(@json($categoriesJson));
				console.log("api: InfrastructurePointsData = ", InfrastructurePointsData);
				console.log("api: InfrastructureFilterData = ", InfrastructureFilterData);
				console.log("api: InfrastructureCategoryData = ", InfrastructureCategoryData);
            </script>
@endprepend
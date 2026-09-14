@if($images->isNotEmpty())
	<div class="b-s-presintation__slider-wrap">
		<div class="b-quantity b-s-presintation__quantity" data-quantity-presintation="true">
			<span class="b-quantity__current" data-current="true"> </span>
			<span class="b-quantity__total" data-total="true"> </span>
		</div>
		<div class="b-nav-slider" data-presintation-nav="true">
			<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
				<img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
			</button>
			<button class="b-btn b-btn_beige b-btn_lg b-s-presintation__nav-btn">
				<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
			</button>
		</div>
		<div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="7000">
			@foreach($images as $index => $image)
				<div>
					<div class="b-s-presintation__img-wrap">
						<img class="b-s-presintation__img b-s-presintation__img_center" src="{{ $image->getUrl('index')}}" />
						<a class="b-s-presintation__mob-loupe im-popup-link" data-id="house_gallery" data-to-slide="{{ $index }}">
							<span class="b-btn b-btn_round-lg b-btn_transparent-beige">
								<img src="/assets/index2024/img/loupe.svg">
							</span>
						</a>
					</div>
				</div>
			@endforeach
		</div>
	</div>
	<div class="im-popups">
		<div class="im-popup im-popup_full" id="house_gallery" data-close-popup="true" data-static="true">
			<div class="im-popup-inside">
				<div class="b-popup b-popup_no-pads b-popup_transparent">
					<a class="b-popup__close">&#10008;</a>
					<section class="b-s-presintation mb-none">
						<div class="b-s-presintation__slider-wrap">
							<div class="b-quantity b-s-presintation__quantity b-s-presintation__quantity_popup" data-quantity-presintation="true"><span class="b-quantity__current" data-current="true"></span><span class="b-quantity__total" data-total="true"></span>
							</div>
							<div class="b-nav-slider" data-presintation-nav="true">
								<button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
									<img class="b-btn__icon" src="/assets/index2024/img/arr-l-dust.svg" alt="" role="presentation"/>
								</button>
								<button class="b-btn b-btn_beige b-btn_md b-s-presintation__nav-btn-popup">
									<img class="b-btn__icon" src="/assets/index2024/img/arr-r-dust.svg" alt="" role="presentation"/>
								</button>
							</div>
							<div class="b-s-presintation__slider" data-presintation-slider="true" data-timeout="15000" data-touch-drag-no="true">
								@foreach($images as $image)
								<div>
									<div class="b-s-presintation__img-wrap b-s-presintation__img-wrap_h-scroll">
										<img class="b-s-presintation__img b-s-presintation__img_max-height-none b-s-presintation__img_height-popup-slider" src="{{ $image->getUrl('index')}}" />
									</div>
								</div>
								@endforeach
							</div>
							<div class="b-animated-arrows b-s-presintation__arrows b-s-presintation__arrows_popup">
								<span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-l-dust.svg">
								</span>
								<span class="b-animated-arrows__sep"></span>
								<span class="b-btn b-btn_round-md b-btn_transparent-beige">
									<img src="/assets/index2024/img/arr-r-dust.svg">
								</span>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
	</div>
@endif
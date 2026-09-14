@if($images->isNotEmpty())
	<div class="b-variants overflow-h">
		<div class="l-container-fix">
			<div class="b-arrows" data-arrows-offer-carousel="true">
				<button class="b-btn b-btn_transparent b-arrows__btn" type="button">
					<svg class="icon icon-arrow-prev ">
						<use xlink:href="/assets/index2024/img/sprite.svg#arrow-prev"></use>
					</svg>
				</button>
				<button class="b-btn b-btn_transparent b-arrows__btn" type="button">
					<svg class="icon icon-arrow-next ">
						<use xlink:href="/assets/index2024/img/sprite.svg#arrow-next"></use>
					</svg>
				</button>
			</div>
			<div class="b-offer-carousel">
				<div class="b-offer-carousel__carousel" data-offer-carousel="true" data-play="true" data-timeout="3000">
					@foreach($images as $image)
						<div>
							<article class="b-card-offer b-card-offer_third" style="background-image: url({{ optional($image)->getUrl('slider', $page) }});">
								<!-- <span class="b-title-2 b-card-offer__title-numb">{{ str_pad($loop->index+1, 2, '0', STR_PAD_LEFT) }}</span> -->
							</article>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
@endif
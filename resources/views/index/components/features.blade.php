@php( $featuresSliderItems = $houseType->featuresSliderItems())
@if($featuresSliderItems)
	<section class="purchase-terms purchase-terms_small-pad">
	<div class="container">
		<h1 class="title">Особенности </h1>
		<div class="purchase-terms__inner purchase-terms__inner_feature">
			<div class="dots-block purchase-terms__dots-block"></div>
			<div class="purchase-terms__item-col">
				@if($featuresSliderItems->left)
					@foreach($featuresSliderItems->left as $it)
						<article class="purchase-feature">
							<div class="purchase-feature__title-wrap">
								<span class="purchase-feature__title">{{ $it->title }}</span>
							</div>
							@if(!empty($it->custom_attributes->short_content))
								<div class="purchase-feature__text purchase-feature__text_sm">{!! $it->custom_attributes->short_content !!}</div>
							@endif
							@if($it->href)
								<a href="{{ $it->href }}" class="purchase-item__link">Узнать подробнее</a>
							@elseif($it->page_slug)
								<a href="{{ route('index.pages.show', ['slug' => $it->page_slug]) }}" class="purchase-item__link">Узнать подробнее</a>
							@endif
							<div class="purchase-feature__icon" style="background-image: url({{ optional($it->image)->getUrl('card') }})"></div>
						</article>
					@endforeach
				@endif
			</div>
			<div class="purchase-terms__item-col">
				@if($featuresSliderItems->right)
					<article class="purchase-feature purchase-feature_height-100">
						@foreach($featuresSliderItems->right as $it)
							<div class="purchase-feature__slide {{ $loop->first ? 'purchase-feature__slide_act' : ''}}">
								<div class="purchase-feature__title-wrap">
									<span class="purchase-feature__title">{{ $it->title }}</span>
								</div>
								@if(!empty($it->custom_attributes->short_content))
									<div class="purchase-feature__text purchase-feature__text_lg">
										{!! $it->custom_attributes->short_content !!}
									</div>
								@endif
								@if($it->href)
									<a href="{{ $it->href }}" class="purchase-item__link">Узнать подробнее</a>
								@elseif($it->page_slug)
									<a href="{{ route('index.pages.show', ['slug' => $it->page_slug]) }}" class="purchase-item__link">Узнать подробнее</a>
								@endif
								<div class="purchase-feature__icon purchase-feature__icon_lg" style="background-image: url({{ optional($it->image)->getUrl('card') }})"></div>
							</div>
						@endforeach
						@if(count($featuresSliderItems->right) > 1)
							<div class="purchase-terms__btns-wrap">
								<button class="purchase-terms__btn js-feature-prev">
									<img src="/img/arr-l.svg">
								</button>
								<button class="purchase-terms__btn js-feature-next">
									<img src="/img/arr-r.svg">
								</button>
							</div>
						@endif
					</article>
				@endif
			</div>
		</div>
	</div>
	</section>
@endif
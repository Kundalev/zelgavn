@if($purchaseTerms->isNotEmpty())
	<section class="b-s-conditions overflow-h">
		<div class="l-container-fix">
			<span class="b-title-big-2 b-title-big-2_content text-dust-beige">
				<span>Выгодные <br/> </span><span class="text-dust">условия покупки</span>
			</span>
			<div class="b-conditions-carousel">
				<div class="b-conditions-carousel__carousel" data-territory-carousel="true" data-play="true" data-timeout="3000">
					@foreach($purchaseTerms as $purchaseTerm)
						<div>
							<article class="b-conditions-card">
								<a class="b-conditions-card__link" href="/{{ $purchaseTerm->slug }}"></a>
								@if($purchaseTerm->preview)
									<img class="b-conditions-card__icon" src="{{ optional($purchaseTerm->preview)->getUrl('index') }}" alt="" role="presentation"/>
								@endif
								<span class="b-title-4 b-conditions-card__title">{{ $purchaseTerm->title }}</span>
								<div class="b-conditions-card__bottom">
									<div class="b-conditions-card__text">
										<p>{{ $purchaseTerm->custom_attributes->preview_content }}</p>
									</div>
									<div class="b-conditions-card__btn">
										<img class="btn-icon" src="/assets/index2024/img/arr-r-dust.svg">
									</div>
								</div>
							</article>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</section>
@endif
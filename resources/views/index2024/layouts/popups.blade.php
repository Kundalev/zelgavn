<div class="im-popups">
	@include('index2024.popups.success_request')
	@include('index2024.popups.invitation')
	@include('index2024.popups.financial_solution')
</div>
<div class="d-none">
	<div class="b-choose-property" data-dropdown-content="choose-property">
		<a class="b-choose-property__item" href="{{ route('index.realty.search.index') }}">
			<span class="b-choose-property__icon-wrap"> 
				<svg class="icon icon-parameters ">
					<use xlink:href="/assets/index2024/img/sprite.svg?1#parameters"></use>
				</svg>
			</span>
			<span class="b-choose-property__title">Выбор <br/>по параметрам</span>
				<span class="b-btn b-btn_outline-light-green b-btn_square-md"> 
				<svg class="icon icon-arrow-right ">
					<use xlink:href="/assets/index2024/img/sprite.svg?1#arrow-right"></use>
				</svg>
			</span>
		</a>
		<a class="b-choose-property__item" href="{{ route('index.immovables.index') }}">
			<span class="b-choose-property__icon-wrap"> 
				<svg class="icon icon-eye ">
					<use xlink:href="/assets/index2024/img/sprite.svg?1#eye"></use>
				</svg>
			</span>
			<span class="b-choose-property__title">Выбор <br/>по типам домов</span>
			<span class="b-btn b-btn_outline-light-green b-btn_square-md"> 
				<svg class="icon icon-arrow-right ">
					<use xlink:href="/assets/index2024/img/sprite.svg?1#arrow-right"></use>
				</svg>
			</span>
		</a>
	</div>
</div>
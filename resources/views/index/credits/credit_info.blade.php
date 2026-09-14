<div class="brand-card l-grid__calc-card">
	<span class="inner-title brand-card__title">Срок кредитования</span>
	@if($credit->min_duration || $credit->max_duration)
		<div class="bank-item__list-item brand-card__text-list">
			<img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
			<div>
				@if($credit->min_duration)
					<p class="bank-item__list-content"><b>{{ $credit->min_duration }}</b> - минимальный срок кредитования</p>
				@endif
				@if($credit->max_duration)
					<p class="bank-item__list-content"><b>{{ $credit->max_duration }}</b> - максимальный срок кредитования</p>
				@endif
			</div>
		</div>
	@endif
	<div class="form-select">
		<input type="text" class="form-select__input" name="duration" placeholder="Введите значение"/>
		<div class="form-select__btns">
			<label class="check-btn form-select__btn" for="term_year">
				<input placeholder="Введите значение" type="radio" class="check-btn__input" id="term_year" name="duration_type" value="years" checked>
				<div class="check-btn__btn uppercase">Лет</div>
			</label>
			<label class="check-btn form-select__btn" for="term_month">
				<input type="radio" class="check-btn__input" id="term_month" name="duration_type" value="months">
				<div class="check-btn__btn uppercase">Месяцев</div>
			</label>
		</div>
	</div>
</div>
<div class="brand-card l-grid__calc-card">
	<span class="inner-title brand-card__title">Первоначальный взнос</span>
	@if($credit->min_deposit || $credit->max_deposit)
		<div class="bank-item__list-item brand-card__text-list">
			<img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
			<div>
				@if($credit->min_deposit)
					<p class="bank-item__list-content"><b>{{ $credit->min_deposit }}</b> - минимальный первоначальный взнос</p>
				@endif
				@if($credit->max_deposit)
					<p class="bank-item__list-content"><b>{{ $credit->max_deposit }}</b> - максимальный первоначальный взнос</p>
				@endif
			</div>
		</div>
	@endif
	<div class="form-select">
		<input type="text" class="form-select__input js-deposit-value" name="deposit" placeholder="Введите значение"/>
		<div class="form-select__btns">
			<label class="check-btn form-select__btn" for="initial_percent">
				<input type="radio" class="check-btn__input js-deposit-type" id="initial_percent" name="deposit_type" value="percent" checked data-sync-hide="initial_caption">
				<div class="check-btn__btn uppercase">%</div>
			</label>
			<label class="check-btn form-select__btn" for="initial_byn">
				<input type="radio" class="check-btn__input js-deposit-type" id="initial_byn" name="deposit_type" value="byn" data-sync-hide="initial_caption">
				<div class="check-btn__btn uppercase">BYN</div>
			</label>
			<label class="check-btn form-select__btn" for="initial_usd">
				<input type="radio" class="check-btn__input js-deposit-type" id="initial_usd" name="deposit_type" value="usd" data-sync-vis="initial_caption">
				<div class="check-btn__btn uppercase">USD*</div>
			</label>
		</div>
	</div>
	<p class="text-brand" data-sync-target="initial_caption" style="display: none;">*По курсу Национального Банка Республики Беларусь на день оплаты</p>
</div>

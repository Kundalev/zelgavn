@extends('index.root')

@section('pageTitle', 'Кредитный калькулятор')

@section('content')
	<section class="content-wrap content-wrap_pb">
		<div class="container">
			<h1 class="title">Кредитный калькулятор</h1>
			<div class="l-grid l-grid_calc">
				<div class="l-grid__content">
					<form class="form-credit js-credits-form" data-custom-form="1" action="{{ route('index.credits.index') }}">
						<div class="brand-card l-grid__calc-card">
							<span class="inner-title brand-card__title">Стоимость квартиры</span>
							<div class="form-select">
								<input type="text" class="form-select__input js-credit-value" name="credit_value" placeholder="Введите значение" readonly value="{{ $creditValue['byn'] }}"/>
								<div class="form-select__btns">
									<label class="check-btn form-select__btn" for="currency_byn">
										<input type="radio" class="check-btn__input js-credit-value-currency" id="currency_byn" name="credit_currency" value="byn" checked data-sync-hide="currency_caption" data-value="{{ $creditValue['byn'] }}">
										<div class="check-btn__btn uppercase">byn</div>
									</label>
									<label class="check-btn form-select__btn" for="currency_usd">
										<input type="radio" class="check-btn__input js-credit-value-currency" id="currency_usd" name="credit_currency" value="usd" data-sync-vis="currency_caption" data-value="{{ $creditValue['usd'] }}">
										<div class="check-btn__btn uppercase">usd *</div>
									</label>
								</div>
							</div>
							<p class="text-brand" data-sync-target="currency_caption" style="display: none;">*По курсу Национального Банка Республики Беларусь на день оплаты</p>
						</div>
						@if($credits->isNotEmpty())
							<div class="brand-card l-grid__calc-card">
								<span class="inner-title brand-card__title-mr-sm">Банк кредитования</span>
								<div class="bank-list">
									@foreach($credits as $credit)
										<label class="bank-item" for="credit_{{ $credit->id }}">
											<input type="radio" class="bank-item__input js-credit-input" name="credit_id" value="{{ $credit->id }}" id="credit_{{ $credit->id }}" data-title="{{ $credit->title }}">
											<div class="bank-item__card">
												<div class="bank-item__top">
													@if($credit->bank && $credit->bank->image)
														<img src="{{ optional($credit->bank->image)->getUrl('main') }}" class="bank-item__img">
													@endif
													<span class="bank-item__icon">
														<img src="https://zelgavan.by/assets/index/img/arrows-down.svg">
													</span>
												</div>
												<div class="bank-item__list">
													@if($credit->p1_percent)
														<div class="bank-item__list-item">
															<img src="https://zelgavan.by/assets/index/img/icon-percent.svg">
															<p class="bank-item__list-content"> <b>{{ $credit->p1_percent }}%</b> - ставка кредитования
																@if($credit->p1_duration)
																 первые {{ $credit->p1_duration }} месяцев
																@endif
															</p>
														</div>
													@endif
													@if($credit->p2_percent)
														<div class="bank-item__list-item">
															<img src="https://zelgavan.by/assets/index/img/icon-percent.svg">
															<p class="bank-item__list-content"> <b>{{ $credit->p2_percent }}%</b> - последующий срок пользования кредитом</p>
														</div>
													@endif
													@if($credit->deposit)
														<div class="bank-item__list-item">
															<img src="https://zelgavan.by/assets/index/img/icon-currency.svg">
															<p class="bank-item__list-content"> <b>{{ $credit->deposit }}</b> - первоначальный взнос</p>
														</div>
													@endif
													@if($credit->duration)
														<div class="bank-item__list-item">
															<img src="https://zelgavan.by/assets/index/img/icon-time.svg">
															<p class="bank-item__list-content"> <b>{{ $credit->duration }}</b> - срок кредитования</p>
														</div>
													@endif
												</div>
											</div>
										</label>
									@endforeach
								</div>
							</div>
						@endif
						<div class="js-credit-info">
							
						</div>

						<div class="form-credit-bottom">
							<p class="text-brand">*Информация носит пояснительный характер</p>
							<button type="submit" class="btn-green form-credit-bottom__btn">Рассчитать платеж</button>
						</div>
					</form>
					<div class="js-calculation-wrap"></div>
					
				</div>
				<div class="l-grid__aside">
					<div class="brand-card brand-card_gray-text brand-card_sticky">
						<h3 class="brand-cart__title-3 uppercase">Ваш выбор</h3>
						<p>{{ $apartment->title }}
						@if($houseType)
						, {{ $houseType->title }}
						@endif
						</p>
						@if($quarterTitle)
							<p>{{ $quarterTitle }}</p>
						@endif
						<div class="dashed-sep"></div>
						<div class="js-choice-credit"></div>
						<div class="js-choice-deposit"></div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/index/js/credits.js') }}"></script>
@endpush



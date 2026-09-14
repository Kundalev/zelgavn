<div class="payment-schedule">
	<div class="payment-schedule__top">
		<div class="payment-schedule__top-l">
			<h3 class="uppercase">График платежей</h3>
			<p class="text-brand">*Информация носит пояснительный характер</p>
		</div>
		<div class="payment-schedule__top-r">
			<div class="form-select__btns">
				<label class="check-btn form-select__btn" for="payment_schedule_byn">
					<input data-tab-input-id="schedule_byn" type="radio" class="check-btn__input" id="payment_schedule_byn" name="payment_schedule" value="byn" checked data-sync-hide="schedule_caption">
					<div class="check-btn__btn uppercase">byn</div>
				</label>
				<label class="check-btn form-select__btn" for="payment_schedule_usd">
					<input data-tab-input-id="schedule_usd" type="radio" class="check-btn__input" id="payment_schedule_usd" name="payment_schedule" value="usd" data-sync-vis="schedule_caption">
					<div class="check-btn__btn uppercase">usd *</div>
				</label>
			</div>
			<p class="text-brand" data-sync-target="schedule_caption" style="display: none;" >*По курсу Нацбанка</p>
		</div>
	</div>
	<div class="tab-container">
		@if(!empty($tabs['byn']))
			<div class="tab-container__item js-act" data-tab-traget-id="schedule_byn">
				<div class="table-scroll">
					<table class="schedule-table">
						<tr>
							<th>Месяц</th>
							<th>Остаток кредита на начало периода, BYN</th>
							<th>Платеж по кредиту, BYN</th>
							<th>Остаток кредита на конец периода, BYN</th>
						</tr>
						@foreach($tabs['byn'] as $row)
							<tr>
								<td>{{ $row['month'] }}</td>
								<td>{{ $row['balance_before'] }}</td>
								<td>{{ $row['payment'] }}</td>
								<td>{{ $row['balance_after'] }}</td>
							</tr>
						@endforeach
					</table>
				</div>
				<div class="grid-double-btn">
					<a class="btn-green js-download-calculation"  data-currency="byn">Скачать расчет</a>
					<a class="btn-green" data-toggle="modal" data-target="#modal-price">Получить консультацию</a>
				</div>
			</div>
		@endif
		@if(!empty($tabs['usd']))
			<div class="tab-container__item" data-tab-traget-id="schedule_usd">
				<div class="table-scroll">
					<table class="schedule-table">
						<tr>
							<th>Месяц</th>
							<th>Остаток кредита на начало периода, $</th>
							<th>Платеж по кредиту, $</th>
							<th>Остаток кредита на конец периода, $</th>
						</tr>
						@foreach($tabs['usd'] as $row)
							<tr>
								<td>{{ $row['month'] }}</td>
								<td>{{ $row['balance_before'] }}</td>
								<td>{{ $row['payment'] }}</td>
								<td>{{ $row['balance_after'] }}</td>
							</tr>
						@endforeach
					</table>
				</div>
				<div class="grid-double-btn">
					<a class="btn-green js-download-calculation" data-currency="usd">Скачать расчет</a>
					<a class="btn-green" data-toggle="modal" data-target="#modal-price">Получить консультацию</a>
				</div>
			</div>
		@endif
	</div>
</div>
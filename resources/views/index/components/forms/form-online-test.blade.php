<div class="container" >
	{!! Form::open(['route' => 'index.user.request.store', 'class' => 'form js-form-ajax', 'data-layer'=>'send_consultation']) !!}

		<div class="input-wrapper">
			<input type="hidden" name="formData" value="Онлайн-консультация">
			<div class="row">
				<div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
					{{-- <div class="form-row" style="margin-bottom: 1rem; width:100%;">--}}
					<input type="hidden" name="formData" value="Записаться на онлайн-консультацию">
					<label class="col-form-label" for="name">Имя:</label>
					{{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation",'name' => "name" ]) }}
					{{-- </div>--}}
				</div>
				<div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone">
					<label class="col-form-label" for="recipient-phone">Телефон:</label>
					<div class="input-country">
						<select class="styler js-value">
							<option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="../img/belarus.svg">+375</option>
							<option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="../img/russia.svg">+7</option>
							<option class="no-mask">Другая</option>
						</select>
						<input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
						{{ Form::tel('phone', null, ['class' => "input--hidden"]) }}

					</div>
				</div>
			</div>
		</div>

		<div class="form-group">
			<label class="col-form-label" for="message">Сообщение:</label>
			{{ Form::textarea('message', null, ['placeholder' => "Укажите предпочтительное время",'name' => "message",'rows' => "5",'id' => "message",'class' => "message form-control teatarea-consultation"]) }}

		</div>
		<div class="form-group required--check">
			<input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
			<label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
		</div>
		<input class="btn-green required--sbmt js-button-replace" style="padding: 19px 60px;" type="submit" value="Записаться на консультацию">
	{!! Form::close() !!}
</div>
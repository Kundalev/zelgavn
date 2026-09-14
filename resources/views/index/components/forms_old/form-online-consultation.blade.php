
{!! Form::open(['route' => 'index.usercons.request.store', 'class' => 'js-form-ajax']) !!}
<div class="row">
	<div class="col-md-6 col-sm-12">
		<div class="form-row" style="margin-bottom: 1rem; width:100%;">
			<input type="hidden" name="formData" value="Записаться на онлайн-консультацию">
			<label class="col-form-label" for="name">Имя:</label>
             {{ Form::text('name', null, ['placeholder' => "Представьтесь, пожалуйста", 'class' => "name form-control input-consultation",'name' => "name" ]) }}
		</div>
	</div>
	<div class="col-md-6 col-sm-12">
		<label class="col-form-label" for="recipient-phone">Телефон:</label>
        {{ Form::text('phone', null, ['placeholder' => "+375",'name' => "phone",'id' => "recipient-phone",'class' => "phone form-control input-consultation",'value' => ""]) }}
        
	</div>
</div>
<div class="row">
	<div class="col-md-6 col-sm-12">
		<div class="form-group">
			<label class="col-form-label" for="datetime">Дата и время:</label>
			<div class="input-group date" id="datetimepicker1">
				
            {{ Form::text('datetime', null, ['placeholder' => "Выберите удобное время",'name' => "datetime",'id' => "datetime",'class' => "form-control input-consultation" ]) }}
                <span class="input-group-addon"><img src="/uploads/wysiwyg/images/KPdSNqCEenKQHCyR.png" class="fr-fic fr-dib" data-result="success">&nbsp;&nbsp;</span></div>
		</div>
	</div>
	<div class="col-md-6 col-sm-12">
		<div class="form-group">
			<label class="col-form-label" for="recipient-mail">Логин в Skype:</label>
            {{ Form::text('skype', null, ['placeholder' => "Skype",'name' => "skype",'id' => "recipient-mail",'class' => "email form-control input-consultation"]) }}
		</div>
	</div>
</div>
<div class="form-group">
	<label class="col-form-label" for="message">Сообщение:</label>
    {{ Form::textarea('message', null, ['placeholder' => "Что вас интересует",'name' => "message",'rows' => "5",'id' => "message",'class' => "message form-control teatarea-consultation"]) }}
   
</div>

<p>
	<button class="btn-green js-button-replace" style="padding: 19px 60px;" type="submit">Записаться</button>
</p>
{!! Form::close() !!}
@extends('index.root')

@section('pageTitle', $page->custom_attributes->title)

@if(session('mamapro') != 1)
	@section('body-class', 'mamapro-blured')
@endif

@section('content')
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker.min.css"> 
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker-standalone.css"> 

	<section class="page-content">
		<section class="one-new">
			<div class="container">
				<h2 class="title">
					{{ $page->custom_attributes->title }}
			
				</h2>
				<div class="one-new__content">
					<div class="one-new__text">
					 {!! $page->custom_attributes->content !!}
						
						@if ( in_array($page->custom_attributes->title, ["Тестовая", "Онлайн-консультация"]) )
							@include('index.components.forms.form-online-test')
						@endif
					  
					 
					</div>
				</div>
				@if($page->images->count())
					<div class="cottage-type__slider horizontal-slider">
						@foreach($page->images as $image)
							<div class="horizontal-slider__item">
								<img src="{{ optional($image)->getUrl('index') }}" alt="">
							</div>
						@endforeach
					</div>
				@endif
				<div class="one-new__content">
					<div class="one-new__text">
						{!! $page->custom_attributes->content_two !!}
						 
					</div>
				</div>
			</div>
		</section>


		@include('index.components.forms.form-name-phone')
	</section>
	@if(session('mamapro') != 1)
		<div class="modal fade show mamapro-modal" id="modal-mamapro" tabindex="-1" role="dialog" style="padding-right: 17px; display: block;" aria-modal="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal__title">
						Регистрация на Ярмарку "Гуканне вясны"
					</div>
					<div class="modal__subtitle">
						<!-- Для жителей Зеленой гавани и Новой боровой -->
					</div>
					{!! Form::open(['route' => 'index.user.request.store', 'class' => '_form', 'data-layer'=>'mamapro']) !!}
						<div class="input-wrapper">
							<input type="hidden" name="formData" value="Специальное предложение для участников семинара welcome spring">
							<div class="row">
								<div class="col-md-6 col-sm-12 required--input" style="margin-bottom: 1rem;">
									{{ Form::text('name', null, ['placeholder' => "Ваше имя",'class' => "form-control input-consultation"]) }}
								</div>
								<div class="col-md-6 col-sm-12 num--inset input--mask input--mask--required required js-phone" style="margin-bottom: 1rem;">
									<div class="input-country">
										<select class="styler js-value">
											<option data-mask="(99) 999-99-99" data-value="(99) 999-99-99" data-placeholder="(__) ___-__-__" data-img="/img/belarus.svg">+375</option>
											<option data-mask="(999) 999-99-99" data-value="(999) 999-99-99" data-placeholder="(___) ___-__-__" data-img="/img/russia.svg">+7</option>
											<option class="no-mask">Другая</option>
										</select>
										<input class="form-control phone input--main js-value" type="tel" data-mask="(99) 999-99-99" data-placeholder="(__) ___-__-__" placeholder="(__) ___-__-__">
										{{ Form::tel('phone', null, ['class' => "input--hidden"]) }}
									</div>
								</div>
							</div>
						</div>
						<div class="form-group required--check">
							<input id="test-checkbox" class="styler" name="personal_data" type="checkbox">
							<label for="test-checkbox">Я согласен(а) с условиями обработки <a style="color: #8e9b6d;" href="/pages/usloviya-obrabotki" target="_blank">персональных данных</a>.</label>
						</div>
						
						<input type="hidden" name="mamapro" value="1">
						<button class="btn-green required--sbmt js-button-replace w-100" style="padding: 19px 60px;" type="submit">Отправить</button>
						{!! Form::close() !!}
				</div>
			</div>
		</div>
	@endif
@endsection



<style>
    .bootstrap-datetimepicker-widget{
     background: #333336 !important;
    }
    .input-consultation{
     border-radius: 0px !important;   
    }
    .input-consultation:active{
    background: #333336!important;   
    }
     .input-consultation:focus{
    background: #333336!important; 
    border-color: none!important;
    outline: 0!important;
    box-shadow: none!important;
     color: white!important;
    }
    .teatarea-consultation{
    border-radius: 0px!important;background: #333336!important;border: 0!important;
    }
    .teatarea-consultation:focus{
    background: #333336!important; 
    border-color: none!important;
    outline: 0!important;
    box-shadow: none!important;
    color: white!important;  
    }
    .teatarea-consultation:active{
        color: white!important; 
    }
</style>


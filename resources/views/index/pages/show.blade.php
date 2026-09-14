@extends('index.root')

@section('pageTitle', $page->custom_attributes->title)

@section('content')
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker.min.css"> 
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker-standalone.css"> 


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


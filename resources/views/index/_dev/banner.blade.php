@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
	@auth
	
	<div class="b-presentation">
		<a href="http://info.zelgavan.by/online-prezentaciya" class="b-presentation__link">
			<img src="{{ asset('assets/index/img/gif_desk.gif') }}" class="b-presentation__img-desk" />
		</a>
		<a href="http://info.zelgavan.by/online-prezentaciya" class="b-presentation__mob-wrap">
			<img src="{{ asset('assets/index/img/gif-mobile.gif') }}" class="b-presentation__img-mob" />
		</a>
	</div>

    
	@endauth
@endsection
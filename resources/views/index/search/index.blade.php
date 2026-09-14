@extends('index.root')

@section('pageTitle', 'Подбор свободной квартиры')

@section('content')
	<section class="content-wrap search">
		<div class="container">
			<div class="room-list">
				<h3 class="room-list__title">Подбор свободной квартиры</h3>
				@if(!$apartments->isEmpty())
					@foreach($apartments as $apartment)
						@include('index.components.apartment_card')
						
					@endforeach
				@else
					<p>Квартиры не найдены</p>
				@endif
			</div>
		</div>
	</section>
@endsection
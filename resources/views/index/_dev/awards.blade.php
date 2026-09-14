@extends('index.root')

@section('pageTitle', 'awards')

@section('content')
	@auth
		<!-- <a href="#" data-toggle="modal" data-target="#submit_application" class="open-submit-application" style="margin-top: 100px; display: inline-block">Popup</a> -->
		@include('index.components.popups.auto-callback')
		
		<section class="content-wrap content-wrap_pb">
			<div class="container">
				<div class="b-awards">
					<div class="row">
						<div class="col-12 col-md-4 b-awards__top-col">
							<p class="b-awards__top-subtitle">Награды</p>
							<div class="subtitle b-awards__subtitle">Мы выйграли награды в номинациях</div>
						</div>
						<div class="col-12 col-md-8">
							<div class="b-awards-list">
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/award-big.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_residetial_1.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_residential_2.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_1.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_2.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_3.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_winner_4.png">
								</div>
								<div class="b-awards-list__item">
									<img class="b-awards-list__img" src="https://zelgavan.by/assets/index/img/awards_apartment.png">
								</div>								
							</div>
						</div>
					</div>
				</div>

			</div>
			
		</section>
		@include('index.components.forms.form-name-phone')
	@endauth
@endsection
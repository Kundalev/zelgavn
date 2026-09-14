@extends('index.root')

@section('pageTitle', 'О застройщике')

@section('content')
	<section class="dev-main">
		<div class="dots-block"></div>
		<div class="container">
			<div class="dev-main__inner">
				<div class="dev-main__content">
					<h1 class="dev-main__title">
						{{ $aboutDeveloper->custom_attributes->title }}
					</h1>
					<div class="dev-main__subtitle">
						{{ $aboutDeveloper->custom_attributes->subtitle }}
					</div>
				</div>
				<div class="dev-main__logo">
					<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="62 291 283.25 105.66">
						<path d="M333.323 340.556C330.523 348.256 329.523 349.456 322.723 349.456C315.923 349.456 315.823 348.156 318.523 340.556C321.323 332.856 322.323 331.656 329.123 331.656C336.023 331.756 336.023 333.056 333.323 340.556ZM342.923 340.556C343.923 337.356 345.923 331.656 345.023 328.856C344.123 325.856 339.923 325.356 336.823 325.256C332.423 324.956 324.323 324.956 320.223 325.856C314.523 327.056 312.623 330.356 310.723 335.556C309.523 338.956 307.123 346.256 306.723 349.556C306.123 354.956 310.023 355.656 315.023 356.056C319.423 356.356 327.423 356.356 331.623 355.456C336.123 354.456 338.323 352.156 339.923 348.656C341.223 346.056 342.023 343.256 342.923 340.556ZM213.523 332.256L215.023 343.256H203.923L212.223 332.256H213.523ZM207.623 325.456L184.023 355.756H194.423L198.323 350.556H215.923L216.623 355.756H226.723L222.323 325.456H207.623ZM229.923 344.956H240.423L242.323 339.156H231.823L229.923 344.956ZM259.323 355.756L268.923 325.456H255.723L245.023 333.456L247.623 339.656L256.323 333.356H257.623L250.523 355.756H259.323ZM294.523 340.556C291.723 348.256 290.723 349.456 283.923 349.456C277.123 349.456 277.023 348.156 279.723 340.556C282.523 332.856 283.523 331.656 290.223 331.656C297.223 331.756 297.223 333.056 294.523 340.556ZM304.123 340.556C305.123 337.356 307.123 331.656 306.223 328.856C305.323 325.856 301.123 325.356 298.023 325.256C293.623 324.956 285.523 324.956 281.423 325.856C275.723 327.056 273.823 330.356 271.923 335.556C270.723 338.956 268.323 346.256 267.923 349.556C267.323 354.956 271.223 355.656 276.223 356.056C280.623 356.356 288.623 356.356 292.823 355.456C297.323 354.456 299.523 352.156 301.123 348.656C302.423 346.056 303.223 343.256 304.123 340.556Z" fill="white" fill-opacity="0.4"/>
						<path d="M140.723 361.856C140.923 362.056 141.023 362.356 141.123 362.656H137.423C137.523 362.256 137.723 361.856 138.023 361.656C138.323 361.356 138.723 361.256 139.223 361.256C139.523 361.256 139.823 361.356 140.023 361.456C140.323 361.456 140.523 361.656 140.723 361.856ZM97.6227 371.856C93.6227 365.356 91.0227 360.656 88.3227 355.356C83.6227 346.056 74.9227 348.156 70.1227 353.456C62.0227 362.456 60.6227 373.756 63.1227 381.756C66.3227 392.456 76.5227 396.656 88.8227 396.656C93.1227 396.656 99.9227 396.156 103.223 392.156C105.123 389.856 105.323 386.456 104.223 383.456C103.223 380.156 99.2227 374.456 97.6227 371.856ZM135.623 340.556C135.623 344.456 138.123 347.456 142.123 347.456C146.023 347.456 148.623 344.356 148.623 340.556C148.623 336.856 146.023 333.756 142.123 333.756C138.123 333.756 135.623 336.756 135.623 340.556ZM173.223 384.556C172.523 389.256 169.423 393.156 165.223 395.156C161.323 397.056 153.523 396.756 149.423 396.056C128.723 392.456 112.423 382.156 101.223 365.356C103.523 366.556 106.323 367.256 109.823 367.256C118.923 367.256 125.023 362.056 125.023 354.656C125.023 350.556 123.023 347.756 119.823 346.056C122.323 344.256 123.823 341.556 123.823 337.656C123.823 330.456 118.223 325.456 109.823 325.456C101.323 325.456 95.9227 330.456 95.4227 338.156H104.723C104.923 335.356 107.123 333.456 110.023 333.456C113.023 333.456 114.923 335.256 114.923 338.056C114.923 340.756 112.823 342.656 109.623 342.656H106.123V349.956H109.623C113.023 349.956 115.623 351.756 115.623 354.556C115.623 357.156 113.323 359.056 110.123 359.056C106.023 359.056 104.523 357.256 103.923 354.456H95.2227C88.5227 339.156 88.7227 320.556 96.7227 305.856C99.6227 300.456 104.223 294.056 110.023 291.956C118.923 288.856 126.623 293.756 132.223 300.056C137.223 305.656 144.623 316.256 151.723 328.356C149.123 326.456 145.823 325.356 142.123 325.356C133.023 325.356 126.523 331.656 126.523 340.356C126.523 349.156 133.023 355.656 142.123 355.656C151.223 355.656 157.623 349.156 157.623 340.356C157.623 339.756 157.623 339.156 157.523 338.556C163.723 350.056 169.223 362.156 172.123 371.956C173.323 376.356 173.823 380.156 173.223 384.556ZM133.923 359.656H128.523L128.023 364.256C128.023 364.656 127.923 364.856 127.723 365.056C127.523 365.256 127.323 365.356 127.023 365.356H126.523V367.156H126.823C127.823 367.156 128.523 366.956 129.023 366.456C129.523 365.956 129.823 365.156 129.923 364.056L130.223 361.356H131.923V367.156H133.923V359.656ZM143.223 363.456C143.223 362.756 143.023 362.056 142.723 361.456C142.423 360.856 141.923 360.356 141.323 360.056C140.723 359.656 140.023 359.556 139.323 359.556C138.923 359.556 138.423 359.656 138.023 359.756C137.623 359.856 137.223 360.056 136.923 360.356C136.623 360.556 136.323 360.856 136.123 361.156C135.923 361.456 135.723 361.856 135.623 362.256C135.523 362.656 135.423 363.056 135.423 363.556C135.423 364.656 135.823 365.656 136.523 366.356C137.223 367.156 138.223 367.456 139.323 367.456C140.223 367.456 141.023 367.256 141.623 366.756C142.223 366.256 142.723 365.656 143.023 364.956H140.823C140.723 365.156 140.523 365.356 140.223 365.456C139.923 365.656 139.623 365.656 139.323 365.656C138.823 365.656 138.423 365.556 138.123 365.256C137.823 364.956 137.623 364.556 137.523 364.056H143.223C143.123 363.856 143.223 363.656 143.223 363.456ZM150.723 359.656H143.823V361.456H146.323V367.156H148.323V361.456H150.823V359.656H150.723Z" fill="white" fill-opacity="0.4"/>
					</svg>
				</div>
			</div>
		</div>
	</section>

	<section class="dev-about">
		<div class="container">
			<div class="info-title">
				{{ $aboutDeveloper->custom_attributes->info_title }}
			</div>
			<div class="dev-about__content">
				<div class="subtitle">
					{{ $aboutDeveloper->custom_attributes->short_content }}
				</div>
				<div class="dev-about__right">
					<div class="dev-about__text">
						{!!  $aboutDeveloper->custom_attributes->content !!}
					</div>
					<a href="https://a-100development.by" target="_blank" class="more-link">
						На сайт застройщика
					</a>
				</div>
			</div>
		</div>
	</section>

	<section class="dev-projects">
		<div class="dots-block"></div>
		<div class="container">
			<div class="dots-block"></div>
			<h2 class="title">
				Наши проекты
			</h2>
			<div class="dev-projects__slider slider horizontal-slider">
				@foreach($sliders as $slider)
					<div class="horizontal-slider__item item">
						<img src="{{ optional($slider->image)->getUrl('index') }}" alt="">
						<div class="item__content">
							<div class="item__name">
								{{ $slider->custom_attributes->title }}
							</div>
							<a href="{{ $slider->custom_attributes->site_url }}" target="_blank" class="item__link">
								{{ $slider->custom_attributes->site_name }}
							</a>
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</section>

	<section class="dev-logos">
		<div class="container">
			<div class="info-title">
				РЕАЛИЗОВАННЫЕ ПРОЕКТЫ
			</div>
			<div class="dev-logos__content">
				<div class="subtitle">
					Мы уже более 10 лет реализуем успешные проекты
				</div>
				<div class="dev-logos__inner">
					<div class="dev-logos__item item">
						<img src="/assets/index/img/greenbor.png" alt="">
					</div>
					<div class="dev-logos__item item">
						<img src="/assets/index/img/newbor.png" alt="">
					</div>
					<div class="dev-logos__item item">
						<img src="/assets/index/img/pirs.png" alt="">
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="content-wrap content-wrap_pb">
		<div class="container">
			<div class="b-awards">
				<div class="row">
					<div class="col-12 col-md-4 b-awards__top-col">
						<p class="b-awards__top-subtitle">НАГРАДЫ</p>
						<div class="subtitle b-awards__subtitle">Мы выиграли награды в номинациях</div>
					</div>
					<div class="col-12 col-md-8">
						<div class="b-awards-list">
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/award-big.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_residetial_1.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_residential_2.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_winner_1.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_winner_2.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_winner_3.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_winner_4.png">
							</div>
							<div class="b-awards-list__item">
								<img class="b-awards-list__img" src="/assets/index/img/awards_apartment.png">
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</section>
@endsection

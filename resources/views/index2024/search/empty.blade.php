@extends('index2024.layouts.layout', ['body_class' => 'p-property-listings"'])

@section('content')
	<div class="l-container-fix-r">
		{{ Breadcrumbs::render('apartments.rooms', $rooms) }}

		<h2 class="h2 room__title">{{ $rooms }}-комнатные квартиры</h2>

		<!-- <p class="room__text mw-1152">Квартиры в ЖК «Зеленая Гавань» – это не просто метры, это особый образ жизни. К вашим услугам лучшее местоположение, лес поблизости. Лучшее пространство для встреч с друзьями или семейных ужинов.</p>

		<p class="room__text mb-192">Это жилье для тех, кто ценит приватность, комфорт и возможность создать собственный комфорт.</p> -->
	</div>
	<div class="bg-white">
		<div class="l-container-fix-r">
			<section class="section-empty bg-grey">
				<p class="section-empty__title">
					<span class="text-geen-light">Приносим извинения,</span> но все квартиры уже распроданы
				</p>
				<div class="section-empty__info-wrap">
					<div class="section-empty__item">
						<p class="section-empty__text">Вы можете ознакомиться с другими квартирами</p>
						<a class="b-btn b-btn_lg b-btn_dust snow-bg snow-top-second" href="/realty-search">Смотреть</a>
					</div>
					<div class="line-dotted"></div>
					<div class="section-empty__item">
						<p class="section-empty__text">Если Вы хотите подробнее узнать о квартирах, то можете запросить бесплатную консультацию</p>
						<a class="b-btn b-btn_lg b-btn_brand im-popup-link snow-bg snow-top-first" href="/popups/callback" data-form_name="Форма консультация">Консультация</a>
					</div>
				</div>
			</section>
		</div>
	</div>

	<style>
		.bg-white{
			background-color: #fff;
			position: relative;
			padding-top: 96px;
			margin-top: 96px;
			padding-bottom: 32px;
		}
		.bg-white::before{
			clip-path: polygon(0 100%, 100% 0%, 100% 100%);
			content: '';
			position: absolute;
			left: 0;
			top: -96px;
			width: 100%;
			height: 96px;
			background-color: #fff;
			z-index: 3;
		}

		.section-empty{
			border-radius: 12px;
			padding: 40px;
		}

		.section-empty__title{
			color: #4A6244;
			font-weight: 400;
			font-size: 32px;
			line-height: 0.9;
			margin-bottom: 42px;
		}

		.section-empty__item{
			display: flex;
			align-items: center;
			justify-content: space-between;

			gap: 20px;
		}

		.section-empty__text{
			font-weight: 400;
			font-size: 16px;
			line-height: 1.19;
			margin: 0;
			flex-shrink: 1;
 			min-width: 0;
		}


		.bg-grey{
			background: #f5f5f5;
		}

		.text-geen-light{
			color: #8E9C74;
		}

		.b-s-callback{
			background-color: #fff;
		}

		.room__title{
			color: #504d4f;
			margin-bottom: 80px !important;
		}

		.line-dotted{
			background-image: url(../img/gray-line.svg);
			height: 2px;
			width: 100%;
			opacity: .3;
			margin: 20px 0;
		}
		@media(max-width: 1024px){
			
			.room__title{
				margin-bottom: 40px !important;
			}
			
			.bg-white{
				padding-top: 60px;
				padding-bottom: 20px;
			}
			.bg-white::before{
				height: 40px;
				top: -39px;
			}
			.section-empty{
				padding: 20px;
			}
			.section-empty__title{
				margin-bottom: 28px;
			}
			.section-empty__text{
				font-size: 14px;
				line-height: 1.36;
			}
		}
		@media(max-width: 768px){
			.section-empty__title{
				font-size: 20px;
			}
			.section-empty__item{
				flex-direction: column;
				align-items: start;
			}
		}
	</style>
	@include('index2024.partials.callback')
	@include('index2024.partials.construction_progress')
@endsection

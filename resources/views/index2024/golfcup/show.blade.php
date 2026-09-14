@extends('index2024.layouts.layout', ['body_class' => 'p-text'])

@section('content')
	<div class="l-container-fix-r">
		
		<h1 class="b-title-big-2 b-title-big-2_content text-dust">
			Регистрация на мастер-класс по гольфу окончена.
		</h1>
	</div>
	
		<section class="b-s-presintation cut-line-top mb-none">
			<div class="b-btn-circle b-btn-circle_md b-btn-circle_white b-s-presintation__btn-circle">
				<svg class="icon icon-scroll ">
					<use xlink:href="/assets/index2024/img/sprite.svg#scroll"></use>
				</svg>
			</div>
			<div class="b-s-presintation__img-wrap">
				<div class="b-s-presintation__logo-home"></div>
				<img class="b-s-presintation__img" src="/uploads/wysiwyg/images/cup.jpg" alt="" role="presentation"/>
			</div>
		</section>
	

	<section class="b-s-text">
		<div class="l-container-fix-r">
	
<h3 class="text-dust">Мастер-класс по гольфу для жителей Зелёной гавани</h3>
<p>В рамках проведения престижного международного турнира «Кубок братства: Беларусь — Россия», где Зелёная гавань выступает Генеральным партнёром, мы приглашаем жителей нашего комплекса принять участие в мастер-классе по гольфу.</p>

<p><strong>📅 Дата:</strong> 27 июля 2025</p>
<p><strong>📍 Место:</strong> Нижний шатёр гольф-клуба</p>
<p><strong>🕒️ Время:</strong></p>
<ul>
    <li>15:00 — сбор участников</li>
    <li>15:30–17:00 — мастер-класс для новичков и начинающих</li>
</ul>
<p>Дресс-код: Smart Casual, обувь без каблука</p>                                                                                                                                                                                                       
<p><strong>🎉 После:</strong> возможность присутствовать на церемонии награждения и вечернем мероприятии турнира</p>

<h3 class="text-dust">Важно:</h3>
<ul>
    <li>Количество мест ограничено.</li>
    <li>Для каждого участника заполняется отдельная регистрационная форма (если вы планируете посетить МК вдвоём, заполните форму дважды).</li>
    <li>Участие бесплатное, доступно только для жителей Зелёной гавани.</li>
</ul>
		</div>
	</section>


	@include('index2024.partials.construction_progress')
@endsection
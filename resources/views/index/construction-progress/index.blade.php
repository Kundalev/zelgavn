@extends('index.root')

@section('pageTitle', 'Ход строительства')

@section('content')
    <section class="construction">
        <div class="container">
            <h1 class="main-title">
                Ход строительства
            </h1>
            <div class="construction__time-slider time-slider">
                @foreach($photoReports as $photoReport)
                    <div class="time-slider__item">
                        <a href="{{ route('index.construction.progress.show', ['date' => $photoReport->date->format('m-Y')]) }}"
                           class="{{  $photoReport->id == $photoReportCurrent->id ? 'time-slider__link_active' : '' }} time-slider__link">
                            {{ __('dates.month.long.' . $photoReport->date->month ) . ' ' . $photoReport->date->year }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="construction__inner">
            <div class="container">
                <div class="construction__photo">
                    @foreach($photoReportCurrent->images as $image)
                        <div class="construction__photo-item">
                            <a data-fancybox="progress" href="{{ optional($image)->getUrl('large') }}" tabindex="0">
                                <img src="{{ optional($image)->getUrl('index') }}" alt="">
                            </a>
                        </div>
                    @endforeach
                </div>
                @if($photoReportCurrent->custom_attributes->content)
                    <div class="one-new__content">
                        <div class="one-new__text">
                            {!! $photoReportCurrent->custom_attributes->content !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection


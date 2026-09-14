@extends('index.root')

@section('pageTitle', 'Фотоотчет')

@section('content')
    <section class="construction">
        <div class="container">
            <h1 class="main-title">
                Фотоотчет
            </h1>
            @if(!$photoGalleries->isEmpty())
                <div class="construction__time-slider time-slider">
                    @foreach($photoGalleries as $photoGallery)
                        <div class="time-slider__item">
                            <a href="{{ route('index.photo_gallery.show', ['date' => $photoGallery->date->format('m-Y')]) }}"
                               class="{{  $photoGallery->id == $photoGalleryCurrent->id ? 'time-slider__link_active' : '' }} time-slider__link">
                                {{ __('dates.month.long.' . $photoGallery->date->month ) . ' ' . $photoGallery->date->year }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
            <div class="construction__inner">
                <div class="container">
                    @if(!$photoGalleries->isEmpty())
                        <div class="construction__photo">
                            @foreach($photoGalleryCurrent->images as $image)
                                <div class="construction__photo-item">
                                    <a data-fancybox="progress" href="{{ optional($image)->getUrl('large') }}" tabindex="0">
                                        <img src="{{ optional($image)->getUrl('index') }}" alt="">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if($photoGalleryCurrent->custom_attributes->content)
                            <div class="one-new__content">
                                <div class="one-new__text">
                                    {!! $photoGalleryCurrent->custom_attributes->content !!}
                                </div>
                            </div>
                        @endif
                    @else
                        <p>Позиций нет</p>
                    @endif
                </div>
            </div>
        
    </section>
@endsection


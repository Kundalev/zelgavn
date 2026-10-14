@push('styles')
    <link rel="stylesheet" href="/assets/index2024/css/territory-amenities.css?v={{ filemtime(public_path('assets/index2024/css/territory-amenities.css')) }}">
@endpush
<ul class="b-territory-amenities" data-territory-amenities>
    @foreach($amenities as $amenity)
        <li class="b-territory-amenities__item">
            <span class="b-territory-amenities__icon" aria-hidden="true">
                <span class="b-territory-amenities__crop" style="width: {{ $amenity['crop_width'] }}%; height: {{ $amenity['crop_height'] }}%;">
                    <img class="b-territory-amenities__image" src="{{ $amenity['src'] }}" alt="" role="presentation" style="width: {{ $amenity['image_width'] }}%; left: {{ $amenity['image_left'] }}%; top: {{ $amenity['image_top'] }}%;">
                </span>
            </span>
            <span class="b-territory-amenities__label">{{ $amenity['label'] }}</span>
        </li>
    @endforeach
</ul>

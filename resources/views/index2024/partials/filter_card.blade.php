@foreach($apartments as $apartment)
    @if(in_array($apartment->status, [1, 3, 5]))
        @include('index2024.apartments.card')
    @endif
@endforeach

<div data-next-page="{{ $apartments instanceof \Illuminate\Contracts\Pagination\Paginator ? $apartments->nextPageUrl() : '' }}" style="display:none;"></div>

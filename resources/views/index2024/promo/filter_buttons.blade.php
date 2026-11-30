<button class="b-complete-rooms__tab-btn" data-promo-tab-btn="all" data-tab-btn-active="true">Все</button>
@foreach($selectionGroups as $group)
  <button class="b-complete-rooms__tab-btn" data-promo-tab-btn="{{ $group['key'] }}">
    @if(str_starts_with($group['key'],'rooms-'))
      {{ substr($group['key'],6) }}<span class="b-complete-rooms__desktop-visible">-комнатная</span>
    @else
      {{ $group['label'] }}
    @endif
  </button>
@endforeach

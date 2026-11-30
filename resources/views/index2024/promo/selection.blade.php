@if(count($selectionItems))
<section class="b-complete-rooms">
  <div class="l-container-fix-c">
    <div class="b-complete-rooms__label">{{ count($allApartments) === count($selectionItems) ? 'Количество комнат' : 'Варианты жилья' }}</div>
    <div class="b-complete-rooms__tabs-btns-wrap">
      @include('index2024.promo.filter_buttons')
    </div>
  </div>
  <div class="b-complete-rooms__tabs">
    <div class="b-complete-rooms__tab-container" data-promo-tab-panel="all" style="display: block;">
      <div class="l-container">
        <div class="b-complete-rooms__grid">
          @foreach($selectionItems as $item)
            @if($item['type'] === 'apartment')
              @include('index2024.apartments.uniq_card', ['apartment'=>$item['entity']])
            @else
              @include('index2024.promo.house_card', ['house'=>$item['entity'],'formatLabel'=>$item['group_label']])
            @endif
          @endforeach
        </div>
      </div>
    </div>
    @foreach($selectionGroups as $group)
      <div class="b-complete-rooms__tab-container" data-promo-tab-panel="{{ $group['key'] }}" style="display: none;">
        @foreach($group['items'] as $item)
          @if($item['type'] === 'apartment')
            @include('index2024.promo.full_apartment', ['apartment'=>$item['entity'],'description'=>$item['description'],'credits'=>$credits])
          @else
            <div class="l-container">
              <div class="b-complete-rooms__grid">
                @include('index2024.promo.house_card', ['house'=>$item['entity'],'formatLabel'=>$item['group_label']])
              </div>
              @if($item['description'])
                <div class="b-s-text">{!! $item['description'] !!}</div>
              @endif
            </div>
          @endif
        @endforeach
      </div>
    @endforeach
  </div>
</section>
@endif

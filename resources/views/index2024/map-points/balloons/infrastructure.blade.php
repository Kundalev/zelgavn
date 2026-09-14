@php
    $isGroup = $object->is_group ?? false;
    $groupedCount = $isGroup ? count($object->grouped_infrastructures ?? []) + 1 : 0; // +1 для основного объекта
    $additionalClasses = $isGroup ? 'b-s-territory-pointer_group' : '';
@endphp

<span class='b-s-territory-pointer {{ $additionalClasses }}' 
      data-title='{{ $object->title }}' 
      data-date='{{ $object->year ? $object->year.' г.' : '' }}' 
      data-tooltip-point-map='true'
      @if($isGroup)
          data-group="true" 
          data-group-count="{{ $groupedCount }}"
      @endif>
    <img class="b-s-territory-pointer__img" src="{{ optional($object->mainImage)->getUrl('point') }}">
    @if($isGroup && $groupedCount > 1)
        <span class="b-s-territory-pointer__value">{{ $groupedCount }}</span>
    @endif
</span>
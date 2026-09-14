@php
    $isGroup = $object instanceof \App\Models\InfrastructureGroup;
    $groupedCount = $isGroup ? $object->infrastructures->count() : 0;
    $additionalClasses = $isGroup ? 'b-s-territory-pointer_group' : '';
@endphp

<span class='b-s-territory-pointer {{ $additionalClasses }}' 
      data-title='{{ $object->title }}' 
      data-date='{{ $object->year ?? '' }}' 
      data-tooltip-point-map='true'
      @if($isGroup)
          data-group="true" 
          data-group-count="{{ $groupedCount }}"
      @endif>
    @if($isGroup && $groupedCount > 0)
        <span class="b-s-territory-pointer__value">{{ $groupedCount }}</span>
    @endif
</span>
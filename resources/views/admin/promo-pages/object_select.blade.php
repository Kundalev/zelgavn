<select id="promo_selection_{{ $index }}" name="selections[{{ $index }}]"
    class="form-control js-form__input js-input-selectize"
    placeholder="Выберите объект или введите название">
    <option value="" @selected($selectedKey === '')>Не выбран</option>
    @if($selectedKey && !array_key_exists($selectedKey,$selectionOptions))
        <option value="{{ $selectedKey }}" selected>{{ $selectedLabels[$selectedKey] ?? $selectedKey }}</option>
    @endif
    @foreach($selectionOptions as $key => $label)
        <option value="{{ $key }}" @selected($selectedKey === $key)>{{ $label }}</option>
    @endforeach
</select>
<small class="form-text text-muted">Откройте список или начните вводить название квартиры, дома, этаж или ID.</small>

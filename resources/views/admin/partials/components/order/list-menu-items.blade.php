<ul class="list-unstyled order__list {{ $level == 1 ? 'js-sortable' : '' }}" data-link="{{ $orderRoute }}">
    @foreach($component->custom_attributes->$keyItems as $key => $name)
        <li class="order__item js-sortable__item" data-id="{{ $key }}">
            <div class="order__item-content">
                <a href="#" class="order__item-content__icon js-sortable__handle">
                    <i class="fe fe-align-justify"></i>
                </a>
                <div>
                    {{ $key }}
                </div>
            </div>
        </li>
    @endforeach
</ul>

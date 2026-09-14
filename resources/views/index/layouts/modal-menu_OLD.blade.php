<div class="modal fade" id="modal-menu" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal__top">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg>
                        <use xlink:href="../assets/index/img/vector.svg#close"></use>
                    </svg>
                </button>
                <div class="modal__logo">
{{--                <img src="/assets/index/img/logo_NY.svg" style="width:50%"/>--}}
                    <svg>
                        <use xlink:href="../assets/index/img/vector.svg#logo"></use>
                    </svg>
                </div>
            </div>
            <div class="modal__nav">
                @foreach($leftMenu->custom_attributes->menu_items as $text => $link)
                    <div class="modal__nav-item">
                        <a href="{{ $link }}" class="modal__nav-link">
                            {{ $text }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="purchase-terms__inner">
    @foreach($purchaseTerms as  $installment)
        <a href="{{ route('index.purchase.terms.show', ['slug' => $installment->slug]) }}" class="purchase-terms__item item">
            <div class="item__top">
                <div class="item__icon">
                    <svg>
                        <use xlink:href="{{ asset('assets/index/img/vector.svg#purchase' . $installment->custom_attributes->icon) }}"></use>
                    </svg>
                </div>
            </div>
            <div class="item__bottom">
                <div class="item__conditions">
                    {{ $installment->custom_attributes->condition }}
                </div>
                <div class="item__name">
                    {{ $installment->title }}
                </div>
                <div class="item__desc">
                    @if($installment->custom_attributes->preview_content)
                        {{ $installment->custom_attributes->preview_content }}
                    @else
                        {!! \App\Services\Prettifier::shortText(strip_tags($installment->content)) !!}
                    @endif
                </div>
            </div>
        </a>
    @endforeach
</div>


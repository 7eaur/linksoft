<div class="sidebar-widget-area" data-card-package-summary>
    <input type="hidden" id="cardServiceId" value="{{ $initialPackage?->id }}">
    <div class="cmn-list2">
        <div class="item">
            <label class="list-label" for="quantityNumber">{{ __('Quantity') }}</label>
            <div class="item-count">
                <button type="button" class="btn-inc-dec" data-card-quantity="-1"
                        aria-label="{{ __('card-packages.decrease') }}" disabled>
                    <i class="fa-regular fa-minus" aria-hidden="true"></i>
                </button>
                <input id="quantityNumber" type="number" inputmode="numeric" min="1"
                       max="{{ $initialPackage ? min(10, $initialPackage->active_codes_count) : 1 }}"
                       value="1" @disabled(!$initialPackage)>
                <button type="button" class="btn-inc-dec" data-card-quantity="1"
                        aria-label="{{ __('card-packages.increase') }}"
                        @disabled(!$initialPackage || $initialPackage->active_codes_count < 2)>
                    <i class="fa-regular fa-plus" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="cmn-list2" aria-live="polite" aria-atomic="true">
        <div class="item">
            <h5 class="mb-0">{{ __('Total price') }}</h5>
            <h5 class="mb-0"><bdi dir="ltr" id="showPrice" data-amount="">{{ $initialPackage ? userCurrencyPosition(showActualPrice($initialPackage)) : '—' }}</bdi></h5>
        </div>
        <hr class="cmn-hr3 m-0">
        <div class="item">
            <div class="list-label">{{ __('Discount') }}</div>
            <bdi dir="ltr" id="showDiscount" data-amount="">{{ $initialPackage ? userCurrencyPosition($initialPackage->getDiscount()) : '—' }}</bdi>
        </div>
    </div>
    <button type="button" data-card-action="buy" @disabled(!$initialPackage)
            class="cmn-btn w-100 mt-20"><span class="btn-ring2" aria-hidden="true"></span> {{ __('Buy Now') }}</button>
    <button type="button" data-card-action="cart" @disabled(!$initialPackage)
            class="cmn-btn2 w-100 mt-20"><span class="btn-ring" aria-hidden="true"></span> {{ __('Add to Cart') }}</button>
</div>

@push('extra_scripts')
<script src="{{ asset('assets/global/js/card-packages.js') }}"></script>
<script>
    initCardPackages({
        loggedIn: {{ Js::from(auth()->check()) }},
        cartUrl: {{ Js::from(route('cart.user.addCart')) }},
        buyUrl: {{ Js::from(route('card.user.singleOrder')) }},
        symbol: {{ Js::from(session()->get('currency_symbol', basicControl()->currency_symbol)) }},
        code: {{ Js::from(session()->get('currency_code', basicControl()->currency_symbol)) }},
        position: {{ Js::from(basicControl()->is_currency_position) }},
        space: {{ Js::from((bool) basicControl()->has_space_between_currency_and_amount) }},
        messages: {
            cartLogin: {{ Js::from(__('Please Login before add to cart')) }},
            buyLogin: {{ Js::from(__('Please Login before purchase card')) }},
            added: {{ Js::from(__('Added Cart')) }},
            failed: {{ Js::from(__('Something went wrong')) }},
        },
    });
</script>
@endpush

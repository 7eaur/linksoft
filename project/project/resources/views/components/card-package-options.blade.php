<fieldset class="card-package-picker card-package-picker--{{ getTheme() === 'dark' ? 'dark' : 'light' }}" data-card-packages>
    <legend class="h5">{{ __('Denomination') }}</legend>
    <div class="card-package-grid">
        @foreach($card->activeServices as $service)
            @php
                $stock = min(10, (int) $service->active_codes_count);
                $rate = (float) session()->get('currency_rate', 1);
            @endphp
            <label class="card-package-option">
                <input type="radio" name="card-package" value="{{ $service->id }}"
                       data-price="{{ round(showActualPrice($service) * $rate, 2) }}"
                       data-discount="{{ round($service->getDiscount() * $rate, 2) }}"
                       data-max="{{ $stock }}"
                       @checked($initialPackage?->id === $service->id) @disabled(!$stock)>
                <img src="{{ $service->imagePath() }}" alt="" width="44" height="44">
                <span class="card-package-copy">
                    <span class="card-package-name">{{ $service->localizedName() }}</span>
                    @if(!$stock)
                        <span class="card-package-stock">{{ __('Out of stock') }}</span>
                    @endif
                </span>
                <span class="card-package-prices">
                    <bdi dir="ltr">{{ userCurrencyPosition(showActualPrice($service)) }}</bdi>
                    @if($service->discount)
                        <s><bdi dir="ltr">{{ userCurrencyPosition($service->price) }}</bdi></s>
                    @endif
                </span>
            </label>
        @endforeach
    </div>
    @unless($initialPackage)
        <p class="card-package-empty mb-0" data-card-packages-empty>{{ __('card-packages.none_available') }}</p>
    @endunless
</fieldset>

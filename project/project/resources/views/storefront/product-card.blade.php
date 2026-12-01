<a class="uc-card" href="{{ $href }}">
    <div class="uc-card__image">
        <img src="{{ $image }}" alt="" width="512" height="512" loading="lazy" decoding="async">
    </div>
    <div class="uc-card__body">
        <h3>{{ app()->getLocale() === 'en' ? (config('storefront.product_aliases')[$title] ?? $title) : $title }}</h3>
        @if(!empty($subtitle))
            <p>{{ $subtitle }}</p>
        @endif
        @isset($price)
            <div class="uc-card__price">
                <bdi dir="ltr">{{ $price }}</bdi>
                @if(!empty($originalPrice) && $originalPrice !== $price)
                    <del><bdi dir="ltr">{{ $originalPrice }}</bdi></del>
                @endif
            </div>
        @endisset
        <span class="uc-card__action">{{ __('View details') }}
            <i aria-hidden="true" class="fa-regular fa-arrow-right-long"></i>
        </span>
    </div>
</a>

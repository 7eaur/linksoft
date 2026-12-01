@if($section && $section['isActive'] && $section['offers']->isNotEmpty())
    <section class="uc-section uc-section--offers">
        <div class="container">
            <div class="uc-section__heading">
                <div>
                    <h2>{{ $section['single']['title'] ?? __('Current offers') }}</h2>
                    <p>{{ $section['single']['sub_title'] ?? '' }}</p>
                </div>
                <p class="uc-deadline">
                    {{ __('Ends') }}
                    <time datetime="{{ $section['campaign']->end_date }}"><bdi>{{ $section['campaign']->end_date }}</bdi></time>
                    <bdi class="uc-countdown" dir="ltr" aria-hidden="true"
                         data-uc-countdown="{{ \Illuminate\Support\Carbon::parse($section['campaign']->end_date)->toIso8601String() }}"></bdi>
                </p>
            </div>
            <div class="uc-grid uc-campaign-grid">
                @foreach($section['offers'] as $offer)
                    @include('storefront.product-card', [
                        'href' => $offer['href'],
                        'image' => $offer['product']->preview_image,
                        'title' => $offer['product']->name,
                        'subtitle' => $offer['service']->name,
                        'price' => userCurrencyPosition(showActualPrice($offer['service'])),
                        'originalPrice' => userCurrencyPosition($offer['service']->price),
                    ])
                @endforeach
            </div>
        </div>
    </section>
@elseif(request()->is('offers'))
    <section class="uc-section">
        <div class="container">
            <div class="uc-empty">
                <p>{{ __('There are no active offers right now.') }}</p>
                <a href="{{ route('page', 'services') }}" class="uc-text-link">{{ __('Browse services') }}</a>
            </div>
        </div>
    </section>
@endif

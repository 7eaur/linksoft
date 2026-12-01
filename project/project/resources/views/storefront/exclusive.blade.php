@if($section && $section['cards']->isNotEmpty())
    <section class="uc-section">
        <div class="container">
            <div class="uc-section__heading">
                <div>
                    <h2>{{ $section['single']['title'] ?? __('Featured digital cards') }}</h2>
                    <p>{{ $section['single']['sub_title'] ?? '' }}</p>
                </div>
                <a class="uc-text-link" href="{{ route('cards') }}">{{ $section['single']['button'] ?? __('View all') }}</a>
            </div>
            <div class="uc-rail" tabindex="0" role="region" aria-label="{{ __('Featured digital cards') }}">
                @foreach($section['cards'] as $card)
                    @include('storefront.product-card', [
                        'href' => $card->card_detail_route,
                        'image' => $card->preview_image,
                        'title' => $card->name,
                    ])
                @endforeach
            </div>
        </div>
    </section>
@endif

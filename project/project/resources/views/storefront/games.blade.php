@if($section && $section['trendingItems']->isNotEmpty())
    <section class="uc-section uc-section--tint">
        <div class="container">
            <div class="uc-section__heading">
                <div>
                    <h2>{{ $section['single']['title'] ?? __('Game top-ups') }}</h2>
                    <p>{{ $section['single']['sub_title'] ?? '' }}</p>
                </div>
                <a class="uc-text-link" href="{{ route('top-up', $section['category'] ? ['category' => $section['category']->id] : []) }}">{{ $section['single']['button'] ?? __('View all') }}</a>
            </div>
            <div class="uc-grid">
                @foreach($section['trendingItems'] as $product)
                    @include('storefront.product-card', [
                        'href' => $product->top_up_detail_route,
                        'image' => $product->preview_image,
                        'title' => $product->name,
                    ])
                @endforeach
            </div>
        </div>
    </section>
@endif

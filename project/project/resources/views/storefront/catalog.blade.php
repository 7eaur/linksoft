@php
    $sectionCopy = $section['single'] ?? [];
    $categories = \App\Models\Category::where('status', 1)->whereIn('type', ['top_up', 'card'])->orderBy('sort_by')->get();
    \App\Models\Category::withLiveCounts($categories);
@endphp
@if($categories->where('active_children', '>', 0)->isNotEmpty())
    <section class="uc-section uc-catalog">
        <div class="container">
            <div class="uc-section__heading">
                <div>
                    <h2>{{ $sectionCopy['title'] ?? __('Shop by category') }}</h2>
                    <p>{{ $sectionCopy['sub_title'] ?? '' }}</p>
                </div>
            </div>
            <div class="uc-category-grid">
                @foreach($categories->where('active_children', '>', 0) as $category)
                    <a href="{{ route($category->type === 'card' ? 'cards' : 'top-up', ['category' => $category->id]) }}" class="uc-category">
                        <i class="fa-regular {{ $category->type === 'card' ? 'fa-credit-card' : 'fa-bolt' }}" aria-hidden="true"></i>
                        <span>{{ __($category->name) }}</span>
                        <i class="fa-regular fa-arrow-right-long uc-direction-icon" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

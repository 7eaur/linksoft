@php($copy = $section['single'] ?? [])
<section class="uc-section uc-support-section">
    <div class="container">
        <div class="uc-section__heading">
            <div><h2>{{ $copy['title'] ?? '' }}</h2><p>{{ $copy['sub_title'] ?? '' }}</p></div>
        </div>
        <div class="uc-support-grid">
            @foreach(['order' => ['how-to-order', 'fa-bag-shopping'], 'faq' => ['faq', 'fa-circle-question'], 'contact' => ['contact', 'fa-headset']] as $key => [$slug, $icon])
                <a class="uc-support-card" href="{{ route('page', $slug) }}">
                    <i class="fa-regular {{ $icon }}" aria-hidden="true"></i>
                    <h3>{{ $copy[$key . '_title'] ?? '' }}</h3>
                    <p>{{ $copy[$key . '_description'] ?? '' }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@php($hero = $section['single'] ?? [])
<section class="uc-hero">
    <div class="container uc-hero__layout">
        <div class="uc-hero__copy">
            <h1>{{ $hero['title'] ?? __('Digital services from Update Card') }}</h1>
            <p>{{ $hero['description'] ?? __('Browse game top-ups, digital cards and subscriptions.') }}</p>
            <div class="uc-hero__actions">
                <a class="uc-button" href="{{ $hero['media']->button_link ?? route('page', 'services') }}">{{ $hero['button'] ?? __('Browse services') }}</a>
                <a class="uc-button uc-button--outline" href="{{ route('page', 'offers') }}">{{ __('Current offers') }}</a>
            </div>
        </div>
        <div class="uc-hero__visual">
            <img src="{{ isset($hero['media']->image->path) ? getFile($hero['media']->image->driver, $hero['media']->image->path) : asset('assets/brand/update-card/hero.avif') }}" width="800" height="540" alt="" fetchpriority="high">
        </div>
    </div>
</section>

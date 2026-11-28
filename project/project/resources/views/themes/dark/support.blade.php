<section class="policy-section">
    <img class="shape2" src="{{ asset(template(true).'/img/background/net-shape.png') }}" alt="GAMOT">
    <img class="shape3" src="{{ asset(template(true).'/img/background/net-left.png') }}" alt="GAMOT">
    <div class="container">
        <div class="row">
            <div class="policy-section-inner">
                <article class="localized-document" lang="{{ $documentLanguage?->short_name ?? app()->getLocale() }}"
                         dir="{{ ($documentLanguage?->rtl ?? session('rtl')) ? 'rtl' : 'ltr' }}">
                    {!! $support !!}
                </article>
            </div>
        </div>
    </div>
</section>


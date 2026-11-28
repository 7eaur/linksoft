
<section class="privacy-section">
    <div class="container">
        <div class="privacy-section-inner">
            <div class="row">
                <div class="col-12">
                <article class="localized-document" lang="{{ $documentLanguage?->short_name ?? app()->getLocale() }}"
                         dir="{{ ($documentLanguage?->rtl ?? session('rtl')) ? 'rtl' : 'ltr' }}">
                    {!! $support !!}
                </article>
                </div>
            </div>
        </div>
    </div>
</section>


@extends(template() . 'layouts.app')

@section('content')
    <section class="cms-translation-pending cms-translation-pending--{{ $selectedTheme }}" data-cms-translation-pending>
        <div class="container py-5">
        <div class="row justify-content-center text-center">
            <div class="col-12 col-md-9 col-lg-7">
                <h1 class="h2 text-break">{{ __('cms.translation_pending') }}</h1>
                <p class="mb-4">{{ __('cms.read_other_language') }}</p>
                @include('components.locale-switch', ['persistCustomer' => true, 'class' => 'cms-translation-action'])
            </div>
        </div>
        </div>
    </section>
@endsection

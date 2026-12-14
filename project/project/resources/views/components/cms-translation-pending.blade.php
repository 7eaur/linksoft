@extends(template() . 'layouts.app')

@section('content')
    <section class="container py-5" data-cms-translation-pending>
        <div class="row justify-content-center text-center">
            <div class="col-12 col-md-9 col-lg-7">
                <h1 class="h2 text-break">{{ __('cms.translation_pending') }}</h1>
                <p class="mb-4">{{ __('cms.read_other_language') }}</p>
                @include('components.locale-switch', ['persistCustomer' => true, 'class' => 'btn btn-outline-primary'])
            </div>
        </div>
    </section>
@endsection

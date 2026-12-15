@extends(template() . 'layouts.app')
@section('title',trans('Card Details'))
@section('content')

    <!-- Banner section start -->
    <div class="banner-section">
        <div class="container">
            <div class="row g-4 g-xxl-5">
                <div class="col-lg-3 col-md-4">
                    <div class="img-box">
                        <img src="{{ getFile($card->image->image_driver ?? null, $card->image->image ?? null) }}" alt="{{$card->localizedName()}}">
                    </div>
                </div>
                <div class="col-lg-9 col-md-8">
                    <div class="text-box">
                        <h4 class="title">{{$card->localizedName()}}</h4>
                        @if($card->instant_delivery)
                            <div class="region mt-2"><i class="fa-regular fa-timer"></i>@lang('Instant Delivery')</div>
                        @endif
                        @if($card->region)
                            <div class="region mt-2"><i class="fa-regular fa-earth-americas"></i>{{ $card->region }}</div>
                        @endif
                        <div class="note-box mt-30">
                            <div class="icon-box"><i class="fa-solid fa-notes"></i></div>
                            <div class="text-box">
                                <h6 class="mb-1">@lang('Important Note:')</h6>
                                <p>{{ $card->displayCopy('note') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner section end -->


    <!-- Product details section start -->
    <section class="product-details-section">
        <div class="container">
            <div class="row g-4 g-xl-5">
                <div class="col-lg-8">
                    @include('components.card-package-options')
                </div>
                <div class="col-lg-4">
                    @include('components.card-package-summary')
                </div>
            </div>
            @include(template() . 'frontend.card.review')
        </div>
    </section>
@endsection

@push('style')
    <style>
        .nav-link.active {
            color: #fff !important;
        }
    </style>
@endpush

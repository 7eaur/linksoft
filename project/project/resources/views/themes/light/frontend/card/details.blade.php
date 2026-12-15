@extends(template() . 'layouts.app')
@section('title',trans('Card Details'))
@section('content')
    <section class="product-details-section">
        <div class="container">
            <div class="card-detail-layout">
                <div class="card-detail-main">
                    <div class="product-details-header mb-4">
                        <div class="img-box">
                            <img src="{{ getFile($card->image->image_driver ?? null, $card->image->image ?? null) }}" alt="{{$card->localizedName()}}">
                        </div>
                        <div class="text-box">
                            <h4 class="mb-10">{{ $card->localizedName() }}</h4>
                            @if($card->displayCopy('note'))
                                <p>{{ $card->displayCopy('note') }}</p>
                            @endif
                            @if($card->instant_delivery)
                                <div class="region mt-2"><i class="fa-regular fa-timer"></i>@lang('Instant Delivery')</div>
                            @endif
                            @if($card->region)
                                <div class="region mt-2"><i class="fa-regular fa-earth-americas"></i>{{ $card->region }}</div>
                            @endif
                        </div>
                    </div>
                    @include('components.card-package-options')
                </div>
                <div class="card-detail-checkout">@include('components.card-package-summary')</div>
                <div class="card-detail-review">@include(template().'frontend.card.review')</div>
                <div class="card-detail-related">@include(template().'frontend.card.related')</div>
            </div>
        </div>

    </section>
@endsection

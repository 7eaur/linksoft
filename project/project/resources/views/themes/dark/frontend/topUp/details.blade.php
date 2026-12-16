@extends(template() . 'layouts.app')
@section('title',trans('Top Up Details'))
@section('content')

    <!-- Banner section start -->
    <div class="banner-section">
        <div class="container">
            <div class="row g-4 g-xxl-5">
                <div class="col-lg-3 col-md-4">
                    <div class="img-box">
                        <img src="{{ $topUp->preview_image }}" alt="{{ $topUp->localizedName() }}">
                    </div>
                </div>
                <div class="col-lg-9 col-md-8">
                    <div class="text-box">
                        <h4 class="title">{{ $topUp->localizedName() }}</h4>
                        @if($topUp->instant_delivery)
                            <div class="region mt-2"><i class="fa-regular fa-timer"></i>@lang('Instant Delivery')</div>
                        @endif
                        @if($topUp->region)
                            <div class="region mt-2"><i class="fa-regular fa-earth-americas"></i>{{ $topUp->region }}</div>
                        @endif
                        <div class="note-box mt-30">
                            <div class="icon-box"><i class="fa-solid fa-notes"></i></div>
                            <div class="text-box">
                                <h6 class="mb-1">@lang('Important Note'):</h6>
                                <p>{{ $topUp->displayCopy('note') }}</p>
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
                    @if($topUp->activeServices->isNotEmpty())
                        <div class="row g-3">
                            @foreach($topUp->activeServices as $key => $service)
                                <div class="col-lg-6">
                                    <a href="javascript:void(0)" class="product-box2 {{$key == 0 ? 'active':''}}"
                                       data-id="{{$service->id}}"
                                       data-price="{{userCurrencyPosition(showActualPrice($service))}}"
                                       data-discount="{{userCurrencyPosition($service->getDiscount())}}">
                                        <div class="left-side">
                                            <div class="img-box">
                                                <img src="{{$service->imagePath()}}" alt="{{$service->localizedName()}}">
                                            </div>
                                            <div class="text-box">
                                                <div class="title">{{ $service->localizedName() }}</div>
                                            </div>
                                        </div>
                                        <div class="right-side">
                                            <div class="price flex-column gap-0">
                                                <div
                                                    class="promo-price">{{userCurrencyPosition(showActualPrice($service))}}</div>
                                                @if($service->discount)
                                                    <div
                                                        class="original-price line-through">{{userCurrencyPosition($service->price)}}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
                <div class="col-lg-4">
                    @include('components.topup-order-form')
                </div>
            </div>
            @include(template().'frontend.topUp.review')
        </div>
    </section>
@endsection
@push('extra_scripts')
    <script>
        'use strict';

        const topupOrder = document.querySelector('[data-topup-order]');
        if (topupOrder) {
            const packages = document.querySelectorAll('.product-details-section .product-box2[data-id]');
            packages.forEach(option => {
                option.addEventListener('click', () => {
                    packages.forEach(entry => entry.classList.toggle('active', entry === option));
                    topupOrder.elements.serviceId.value = option.dataset.id;
                    topupOrder.querySelector('#showPrice').textContent = option.dataset.price;
                    topupOrder.querySelector('#showDiscount').textContent = option.dataset.discount;
                });
            });
        }
    </script>
@endpush

@extends(template() . 'layouts.app')
@section('title',trans('Top Up Details'))
@section('content')
    <section class="product-details-section">
        <div class="container">
            <div class="card-detail-layout">
                <div class="card-detail-main">
                    <div class="product-details-header mb-50">
                        <div class="img-box">
                            <img src="{{getFile($topUp->image->image_driver ?? null, $topUp->image->image ?? null)}}"
                                 alt="{{$topUp->localizedName()}}">
                        </div>
                        <div class="text-box">
                            <h4 class="title">{{$topUp->localizedName()}}</h4>
                            @if($topUp->displayCopy('note'))
                                <p>{{ $topUp->displayCopy('note') }}</p>
                            @endif
                            @if($topUp->instant_delivery)
                                <div class="region mt-2"><i class="fa-regular fa-timer"></i>@lang('Instant Delivery')</div>
                            @endif
                            @if($topUp->region)
                                <div class="region mt-2"><i class="fa-regular fa-earth-americas"></i>{{ $topUp->region }}</div>
                            @endif
                        </div>

                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">@lang('Denomination')</h5>
                        </div>
                        <div class="card-body">
                            @if($topUp->activeServices->isNotEmpty())
                                <div class="row g-4 mt-20">
                                    @foreach($topUp->activeServices as $key => $service)
                                        <div class="col-lg-6 col-md-6">
                                            <a href="javascript:void(0)" class="product-box2 {{$key == 0 ? 'active':''}}"
                                               data-id="{{$service->id}}"
                                               data-price="{{userCurrencyPosition(showActualPrice($service))}}"
                                               data-discount="{{userCurrencyPosition($service->getDiscount())}}">
                                                <div class="left-side">
                                                    <div class="img-box">
                                                        <img src="{{$service->imagePath()}}" alt="{{$service->localizedName()}}">
                                                    </div>
                                                    <div class="text-box">
                                                        <div class="title">{{$service->localizedName()}}</div>
                                                    </div>
                                                </div>
                                                <div class="right-side">
                                                    <div class="price flex-column gap-0">
                                                        <div class="promo-price">{{userCurrencyPosition(showActualPrice($service))}}</div>
                                                        @if($service->discount)
                                                            <div class="original-price line-through">{{userCurrencyPosition($service->price)}}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
                <div class="card-detail-checkout">
                    @include('components.topup-order-form')
                </div>
                <div class="card-detail-review">@include(template().'frontend.topUp.review')</div>
            </div>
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

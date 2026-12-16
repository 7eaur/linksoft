@php
    $firstService = $topUp->activeServices->first();
@endphp

@if(!$firstService)
    <div class="sidebar-widget-area topup-unavailable">
        <p class="mb-0">{{ __('topup-order.unavailable') }}</p>
    </div>
@else
    <form action="{{ route('topUp.user.buy') }}" method="POST" data-topup-order>
        @csrf
        <input type="hidden" name="topUpId" value="{{ $topUp->id }}">
        <input type="hidden" name="serviceId" value="{{ $firstService->id }}">
        <div class="sidebar-widget-area">
            <div class="cmn-list2">
                @foreach($topUp->order_information ?? [] as $info)
                    @continue(!in_array($info->field_type, ['text', 'select'], true))
                    @php
                        $id = 'topup-field-' . $loop->index;
                        $note = $topUp->orderFieldCopy($info, 'note');
                        $placeholder = $topUp->orderFieldCopy($info, 'placeholder');
                    @endphp
                    <div class="topup-order-field">
                        <label class="list-label" for="{{ $id }}">{{ $topUp->orderFieldCopy($info, 'label') }}</label>
                        @if($info->field_type === 'text')
                            <input class="form-control" id="{{ $id }}" name="{{ $info->field_name }}" type="text"
                                   dir="auto" placeholder="{{ $placeholder }}" required
                                   @if(filled($note)) aria-describedby="{{ $id }}-help" @endif>
                        @else
                            <div class="topup-select">
                                <select class="form-select" id="{{ $id }}" name="{{ $info->field_name }}" required
                                        @if(filled($note)) aria-describedby="{{ $id }}-help" @endif>
                                    <option value="">{{ filled($placeholder) ? $placeholder : __('topup-order.choose') }}</option>
                                    @foreach($info->option ?? [] as $key => $option)
                                        <option value="{{ $key }}">{{ $topUp->orderFieldCopy($info, 'option', (string) $key) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        @if(filled($note))
                            <p class="topup-order-help mb-0" id="{{ $id }}-help" dir="auto">{{ $note }}</p>
                        @endif
                    </div>
                @endforeach
                <div class="item">
                    <h5 class="mb-0">@lang('Total price')</h5>
                    <h5 class="mb-0" id="showPrice">{{ userCurrencyPosition(showActualPrice($firstService)) }}</h5>
                </div>
                <hr class="cmn-hr3 m-0">
                <div class="item">
                    <div class="list-label">@lang('Discount')</div>
                    <div id="showDiscount">{{ userCurrencyPosition($firstService->getDiscount()) }}</div>
                </div>
            </div>
            <button type="submit" class="cmn-btn w-100 mt-20">@lang('Buy Now')</button>
        </div>
    </form>
@endif

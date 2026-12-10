<script src="{{ asset(template(true) . '/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{ asset(template(true) . 'js/bootstrap.bundle.min.js')}}"></script>
@stack('js-lib')
<script src="{{ asset(template(true) . 'js/select2.min.js')}}"></script>
<script src="{{ asset(template(true) . 'js/owl.carousel.min.js')}}"></script>
<script src="{{ asset(template(true) . 'js/jquery-ui.min.js')}}"></script>
<script src="{{ asset(template(true) . 'js/swiper-bundle.min.js')}}"></script>

<script src="{{ asset('assets/themes/dark/user/'.getDash().'/js/dashboard.js')}}"></script>

<script src="{{ asset('assets/global/js/axios.min.js') }}"></script>
<script src="{{ asset('assets/global/js/notiflix-aio-3.2.6.min.js') }}"></script>
<script src="{{ asset('assets/global/js/pusher.min.js') }}"></script>
<script src="{{ asset('assets/global/js/vue.min.js') }}"></script>

@push('script')
    @include('partials.catalog-search', ['dismissOnClick' => true])

@endpush

@stack('script')
@stack('extra_scripts')

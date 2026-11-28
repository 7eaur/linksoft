@if(app()->getLocale() === 'ar' || session('rtl') == 1)
    <link rel="stylesheet" href="{{ asset('assets/global/css/localization.css') }}">
@endif

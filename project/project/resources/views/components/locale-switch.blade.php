@php($english = app()->getLocale() === 'en')
<a href="{{ route('language', $english ? 'ar' : 'en') }}"
   class="{{ $class ?? 'text-reset' }}" lang="{{ $english ? 'ar' : 'en' }}"
   dir="{{ $english ? 'rtl' : 'ltr' }}"
   aria-label="{{ __('Switch language') }} · {{ $english ? 'العربية' : 'English' }}">
    {{ $english ? 'العربية' : 'English' }}
</a>

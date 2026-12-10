@php($english = app()->getLocale() === 'en')
@if($english || app(\App\Services\LocalizationService::class)->englishIsAvailable())
    <a href="{{ route('language', $english ? 'ar' : 'en') }}"
       class="{{ $class ?? 'text-reset' }}" lang="{{ $english ? 'ar' : 'en' }}"
       dir="{{ $english ? 'rtl' : 'ltr' }}"
       aria-label="{{ __('Switch language') }} · {{ $english ? 'العربية' : 'English' }}">
        @if($compactOnMobile ?? false)
            <i class="{{ $iconClass ?? 'bi bi-translate' }} d-sm-none" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">{{ $english ? 'العربية' : 'English' }}</span>
        @else
            {{ $english ? 'العربية' : 'English' }}
        @endif
    </a>
@endif

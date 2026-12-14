@php
    $targetLocale = app()->getLocale() === 'en' ? 'ar' : 'en';
    $targetLabel = $targetLocale === 'ar' ? 'العربية' : 'English';
    $targetDirection = $targetLocale === 'ar' ? 'rtl' : 'ltr';
    $label = __('Switch language') . ' · ' . $targetLabel;
@endphp
@if($targetLocale === 'ar' || app(\App\Services\LocalizationService::class)->englishIsAvailable())
    @if($persistCustomer ?? false)
        <form action="{{ route('settingChange') }}" method="POST" class="locale-switch-form">
            @csrf
            <button type="submit" name="language" value="{{ $targetLocale }}"
                    class="locale-switch-button {{ $class ?? 'text-reset' }}"
                    lang="{{ $targetLocale }}" dir="{{ $targetDirection }}" aria-label="{{ $label }}">
    @else
        <a href="{{ route('language', $targetLocale) }}" class="{{ $class ?? 'text-reset' }}"
           lang="{{ $targetLocale }}" dir="{{ $targetDirection }}" aria-label="{{ $label }}">
    @endif
        @if($compactOnMobile ?? false)
            <i class="{{ $iconClass ?? 'bi bi-translate' }} d-sm-none" aria-hidden="true"></i>
            <span class="d-none d-sm-inline locale-switch-compact-label">{{ $targetLabel }}</span>
        @else
            {{ $targetLabel }}
        @endif
    @if($persistCustomer ?? false)
            </button>
        </form>
    @else
        </a>
    @endif
@endif

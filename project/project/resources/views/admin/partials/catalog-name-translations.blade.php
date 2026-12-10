@foreach(['ar' => __('Arabic display name'), 'en' => __('English display name')] as $locale => $label)
    @php($field = 'name_' . $locale)
    <label class="form-label d-block mt-2">
        {{ $label }}
        <input type="text" class="form-control" name="{{ $field }}" maxlength="255"
               dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}"
               value="{{ old($field, ($catalogItem ?? null)?->{$field}) }}">
    </label>
    @error($field)
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
@endforeach

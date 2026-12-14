@foreach(['ar' => 'العربية', 'en' => 'English'] as $locale => $label)
    <fieldset lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="border rounded p-3 mb-3">
        <legend class="float-none w-auto px-2 fs-5"><bdi>{{ $label }}</bdi></legend>
        @foreach(['description' => 'Description', 'guide' => 'Guide', 'note' => 'Note'] as $key => $caption)
            @php($field = "localized_copy.$locale.$key")
            <div class="mb-3">
                <label class="form-label" for="localized-copy-{{ $locale }}-{{ $key }}">{{ __($caption, [], $locale) }}</label>
                <textarea class="form-control @error($field) is-invalid @enderror" id="localized-copy-{{ $locale }}-{{ $key }}" name="localized_copy[{{ $locale }}][{{ $key }}]" maxlength="{{ $key === 'note' ? 500 : 12000 }}" rows="{{ $key === 'note' ? 2 : 4 }}">{{ old($field, data_get($catalogItem->localized_copy ?? [], "$locale.$key")) }}</textarea>
                @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        @endforeach
        @foreach((array) ($catalogItem->order_information ?? []) as $info)
            @php($hash = \App\Services\LocalizedCatalogCopy::key((string) ($info->field_name ?? '')))
            <fieldset class="border rounded p-2 mb-2">
                <legend class="float-none w-auto fs-6"><bdi>{{ $info->field_value ?? $info->field_name ?? '' }}</bdi></legend>
                @foreach(['label' => 'Field Name', 'placeholder' => 'Placeholder (optional)', 'note' => 'Note'] as $key => $caption)
                    @php($field = "localized_copy.$locale.fields.$hash.$key")
                    <label class="form-label" for="localized-copy-{{ $locale }}-{{ $hash }}-{{ $key }}">{{ __($caption, [], $locale) }}</label>
                    <input class="form-control mb-2 @error($field) is-invalid @enderror" id="localized-copy-{{ $locale }}-{{ $hash }}-{{ $key }}" name="localized_copy[{{ $locale }}][fields][{{ $hash }}][{{ $key }}]" maxlength="500" value="{{ old($field, data_get($catalogItem->localized_copy ?? [], "$locale.fields.$hash.$key")) }}">
                    @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
                @endforeach
                @foreach((array) ($info->option ?? []) as $optionKey => $optionLabel)
                    @php($option = \App\Services\LocalizedCatalogCopy::key((string) $optionKey))
                    @php($field = "localized_copy.$locale.fields.$hash.options.$option")
                    <label class="form-label" for="localized-copy-{{ $locale }}-{{ $hash }}-{{ $option }}"><bdi>{{ $optionLabel }}</bdi></label>
                    <input class="form-control mb-2 @error($field) is-invalid @enderror" id="localized-copy-{{ $locale }}-{{ $hash }}-{{ $option }}" name="localized_copy[{{ $locale }}][fields][{{ $hash }}][options][{{ $option }}]" maxlength="500" value="{{ old($field, data_get($catalogItem->localized_copy ?? [], "$locale.fields.$hash.options.$option")) }}">
                    @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
                @endforeach
            </fieldset>
        @endforeach
    </fieldset>
@endforeach

@if(isset($catalogItem))
    <button type="submit" class="btn btn-outline-primary mb-3" name="save_scope" value="localized_copy" formnovalidate>
        {{ __('Save') }} · <bdi lang="ar">العربية</bdi> / <bdi lang="en">English</bdi>
    </button>
@endif

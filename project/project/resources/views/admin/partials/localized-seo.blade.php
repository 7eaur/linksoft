@foreach(['ar' => 'العربية', 'en' => 'English'] as $locale => $label)
    <fieldset lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="border rounded p-3 mb-3">
        <legend class="float-none w-auto px-2 fs-5"><bdi>{{ $label }}</bdi></legend>
        @foreach(['page_title' => 'Page Title', 'meta_title' => 'Meta Title', 'meta_keywords' => 'Meta Keywords', 'meta_description' => 'Meta Description', 'og_description' => 'OG Description'] as $key => $caption)
            @php($field = "localized_seo.$locale.$key")
            @php($id = "localized-seo-$locale-$key")
            <div class="mb-3">
                <label class="form-label" for="{{ $id }}">{{ __($caption, [], $locale) }}</label>
                @if(in_array($key, ['meta_description', 'og_description'], true))
                    <textarea id="{{ $id }}" name="localized_seo[{{ $locale }}][{{ $key }}]" class="form-control @error($field) is-invalid @enderror" maxlength="500" rows="3">{{ old($field, data_get($record->localized_seo, "$locale.$key")) }}</textarea>
                @else
                    <input id="{{ $id }}" name="localized_seo[{{ $locale }}][{{ $key }}]" class="form-control @error($field) is-invalid @enderror" maxlength="{{ ['page_title' => 100, 'meta_title' => 191, 'meta_keywords' => 1000][$key] }}" value="{{ old($field, data_get($record->localized_seo, "$locale.$key")) }}">
                @endif
                @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        @endforeach
    </fieldset>
@endforeach

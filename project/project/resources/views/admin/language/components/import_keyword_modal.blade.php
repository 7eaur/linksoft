<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel"
     data-bs-backdrop="static"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="TranslateModalLabel"><i
                        class="fa-light fa-file-import"></i> @lang("Import Keywords")</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <form action="{{ route('admin.language.import.json') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group ">
                        <label for="inputName" class="form-label form-title">@lang('Import Keywords')</label>
                        <div class="tom-select-custom">
                            <input type="hidden" name="my_lang" value="{{ $language->id }}">
                            <select class="js-select form-select" autocomplete="off" name="lang_id"
                                    data-hs-tom-select-options='{
                                          "placeholder": "Import Languages",
                                          "hideSearch": true
                                        }'>
                                @foreach($languages as $data)
                                    @if($data->id != $language->id)
                                        <option value="{{ $data->id }}">{{ __($data->name) }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    <p class="mt-2">{{ __('Import adds missing keywords and keeps existing values.') }}</p>
                    <label class="form-check-label">
                        <input type="checkbox" name="overwrite" value="1" class="form-check-input">
                        {{ __('Replace existing values') }}
                    </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-white"
                            data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn-sm btn-primary import-language">@lang('Import')</button>
                </div>
            </form>
        </div>
    </div>
</div>

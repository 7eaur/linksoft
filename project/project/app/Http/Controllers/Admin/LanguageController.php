<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Services\LocalizationService;
use App\Services\Translate\BaseTranslateService;
use App\Traits\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LanguageController extends Controller
{
    use Upload;

    public function __construct(private LocalizationService $catalogs, private BaseTranslateService $translator)
    {
    }

    public function index()
    {
        return view('admin.language.list', ['languages' => Language::all()]);
    }

    public function create()
    {
        return view('admin.language.create', ['shortNames' => config('languages.langCode')]);
    }

    public function store(Request $request)
    {
        $data = $this->validateLanguage($request);
        $flag = $this->uploadFlag($request);
        try {
            DB::transaction(function () use ($data, $flag) {
                $languages = Language::orderBy('id')->lockForUpdate()->get();
                $this->assertUnique($languages, $data);
                $source = $languages->firstWhere('default_status', 1)?->short_name ?? 'en';
                $language = Language::create($data + $flag);
                $this->catalogs->createCatalog($language, $source);
                $this->setDefault($language);
            });
        } catch (\Throwable $error) {
            if ($flag) {
                $this->fileDelete($flag['flag_driver'], $flag['flag']);
            }
            throw $error;
        }

        $this->forgetLanguageLists();
        return redirect()->route('admin.language.index')->with('success', __('Language created.'));
    }

    public function edit($id)
    {
        return view('admin.language.edit', [
            'language' => Language::findOrFail($id),
            'shortNames' => config('languages.langCode'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $this->validateLanguage($request, $id);
        $flag = $this->uploadFlag($request);
        try {
            $oldCode = DB::transaction(function () use ($id, $data, $flag) {
                $languages = Language::orderBy('id')->lockForUpdate()->get();
                $language = $languages->find($id);
                abort_unless($language, 404);
                $this->assertUnique($languages->except($id), $data);
                $oldCode = $language->short_name;
                if (in_array($oldCode, LocalizationService::CORE, true)
                    && ($data['short_name'] !== $oldCode || !$data['status'] || $data['rtl'] !== ($oldCode === 'ar'))) {
                    $this->invalid('short_name', 'Arabic and English must remain enabled with their original codes and directions.');
                }
                if ($language->default_status && !$data['default_status']) {
                    $this->invalid('default_lang', 'Select another default language first.');
                }
                if ($oldCode !== $data['short_name']) {
                    $this->catalogs->carryCatalogOnRename($language);
                    $language->notificationTemplates()->update(['lang_code' => $data['short_name']]);
                }
                $language->update($data + $flag);
                $this->setDefault($language);

                return $oldCode;
            });
        } catch (\Throwable $error) {
            if ($flag) {
                $this->fileDelete($flag['flag_driver'], $flag['flag']);
            }
            throw $error;
        }

        if (session('lang') === $oldCode && $data['status']) {
            app(\App\Http\Middleware\Language::class)->setPreference($data['short_name']);
        }
        $this->forgetLanguageLists();
        return back()->with('success', __('Language updated.'));
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $language = Language::lockForUpdate()->findOrFail($id);
            $this->assertOptionalLanguage($language);
            foreach (['users', 'page_details', 'content_details', 'blog_details', 'sell_post_category_details', 'notification_templates'] as $table) {
                if (DB::table($table)->where('language_id', $id)->exists()) {
                    $this->invalid('language', 'This language has linked data. Disable it to keep the data.');
                }
            }
            $language->delete();
        });

        $this->forgetLanguageLists();
        return back()->with('success', __('Language deleted.'));
    }

    public function changeStatus($id)
    {
        DB::transaction(function () use ($id) {
            $language = Language::lockForUpdate()->findOrFail($id);
            $this->assertOptionalLanguage($language);
            $language->update(['status' => !$language->status]);
        });

        $this->forgetLanguageLists();
        return back()->with('success', __('Language status updated.'));
    }

    public function keywords($shortName)
    {
        $language = Language::where('short_name', $shortName)->firstOrFail();
        $keywords = $this->catalogs->catalogForEditing($shortName);
        $languages = Language::all();
        $pageTitle = __('Keywords for :language', ['language' => $language->name]);
        $canTranslate = $shortName !== 'en' && $this->translator->isConfigured();

        return view('admin.language.keywords', compact('language', 'keywords', 'languages', 'pageTitle', 'canTranslate'));
    }

    public function addKeyword(Request $request, $shortName)
    {
        $data = $request->validate(['key' => 'required|string|max:1000', 'value' => 'required|string|max:4000']);
        $this->catalogs->updateKeyword($shortName, $data['key'], $data['value'], true);
        return $this->keywordSaved($shortName);
    }

    public function updateKeyword(Request $request, $shortName, $key)
    {
        $data = $request->validate(['value' => 'required|string|max:4000']);
        $this->catalogs->updateKeyword($shortName, $this->keywordFromRoute($key), $data['value']);
        return $this->keywordSaved($shortName);
    }

    public function updateKey(Request $request, $language)
    {
        $data = $request->validate(['key' => 'required|string|max:1000', 'value' => 'required|string|max:4000']);
        $target = ctype_digit($language) ? Language::findOrFail($language)
            : Language::where('short_name', $language)->firstOrFail();
        $this->catalogs->updateKeyword($target->short_name, $data['key'], $data['value']);

        return $this->keywordSaved($target->short_name);
    }

    public function deleteKeyword($shortName, $key)
    {
        $this->catalogs->deleteKeyword($shortName, $this->keywordFromRoute($key));
        return back()->with('success', __('Keyword removed or restored to its bundled value.'));
    }

    public function importJson(Request $request)
    {
        $data = $request->validate([
            'my_lang' => 'required|integer|exists:languages,id',
            'lang_id' => 'required|integer|different:my_lang|exists:languages,id',
            'overwrite' => 'sometimes|boolean',
        ]);
        $target = Language::findOrFail($data['my_lang']);
        $source = Language::findOrFail($data['lang_id']);
        if ($target->short_name === 'en') {
            $this->invalid('my_lang', 'The English source catalog cannot be imported into.');
        }
        $this->catalogs->import($target->short_name, $this->catalogs->catalogForEditing($source->short_name), $request->boolean('overwrite'));

        return back()->with('success', __('Keywords imported.'));
    }

    public function singleKeywordTranslate(Request $request)
    {
        $data = $request->validate(['shortName' => 'required|string|exists:languages,short_name', 'key' => 'required|string|max:1000']);
        if (!array_key_exists($data['key'], $this->catalogs->catalogForEditing($data['shortName']))) {
            $this->invalid('key', 'Keyword not found.');
        }
        $text = $this->translator->translate($data['shortName'], [$data['key'] => $data['key']]);

        if (!array_key_exists($data['key'], $text)) {
            $this->invalid('key', 'Technical keywords are kept unchanged.');
        }

        return response()->json([
            'message' => __('Review the translation and save it to apply.'),
            'translatedText' => $text[$data['key']],
        ]);
    }

    public function allKeywordTranslate(Request $request, $shortName)
    {
        $request->validate(['overwrite' => 'sometimes|boolean']);
        $snapshot = $this->catalogs->translationSnapshot($shortName);
        $candidates = $this->catalogs->translationCandidates($snapshot, $request->boolean('overwrite'));
        $translations = $this->translator->translate($shortName, $candidates);
        $this->catalogs->publishTranslations($shortName, $translations, $snapshot);

        return back()->with('success', __('Translation completed. :count keywords updated.', ['count' => count($translations)]));
    }

    private function validateLanguage(Request $request, $id = null): array
    {
        $code = $request->input('short_name');
        if (is_string($code)) {
            $request->merge(['short_name' => strtolower($code)]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('languages')->ignore($id)],
            'short_name' => ['required', 'string', 'regex:/^[a-z]{2,3}$/D', Rule::unique('languages')->ignore($id)],
            'rtl' => 'nullable|boolean',
            'status' => 'nullable|boolean',
            'default_lang' => 'nullable|boolean',
            'flag' => 'sometimes|image|mimes:jpg,png,jpeg,webp|max:10240',
        ]);
        if ($request->boolean('default_lang') && $data['short_name'] !== 'ar') {
            throw ValidationException::withMessages(['default_lang' => __('validation.in', ['attribute' => __('Default Language')])]);
        }

        $default = $data['short_name'] === 'ar';
        if ($default && !$request->boolean('status')) {
            $this->invalid('status', 'The default language must be enabled.');
        }

        return [
            'name' => $data['name'],
            'short_name' => $data['short_name'],
            'rtl' => $request->boolean('rtl'),
            'status' => $request->boolean('status'),
            'default_status' => $default,
        ];
    }

    private function assertUnique($languages, array $data): void
    {
        foreach (['name', 'short_name'] as $field) {
            if ($languages->contains(fn ($language) => mb_strtolower($language->$field) === mb_strtolower($data[$field]))) {
                throw ValidationException::withMessages([$field => __('validation.unique', ['attribute' => $field])]);
            }
        }
    }

    private function uploadFlag(Request $request): array
    {
        if (!$request->hasFile('flag')) {
            return [];
        }
        $result = $this->fileUpload($request->file('flag'), config('filelocation.language.path'), null, null, 'webp', 60);
        if (!$result) {
            $this->invalid('flag', 'The language image could not be uploaded.');
        }

        return ['flag' => $result['path'], 'flag_driver' => $result['driver'] ?? 'local'];
    }

    private function setDefault(Language $language): void
    {
        if ($language->default_status) {
            Language::whereKeyNot($language->id)->where('default_status', 1)->update(['default_status' => 0]);
        }
    }

    private function assertOptionalLanguage(Language $language): void
    {
        if ($language->default_status || in_array($language->short_name, LocalizationService::CORE, true)) {
            $this->invalid('language', 'The default language, Arabic, and English must remain enabled.');
        }
    }

    private function keywordSaved(string $locale)
    {
        session()->flash('success', __('Keyword saved.'));
        return response()->json(['url' => route('admin.language.keywords', $locale)]);
    }

    private function keywordFromRoute(string $key): string
    {
        if (str_starts_with($key, '~')) {
            $decoded = base64_decode(strtr(substr($key, 1), '-_', '+/'), true);
            abort_if($decoded === false || !mb_check_encoding($decoded, 'UTF-8'), 404);
            return $decoded;
        }
        return urldecode($key);
    }

    private function forgetLanguageLists(): void
    {
        Cache::forget('language');
        Cache::forget('footer_language');
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => __($message)]);
    }
}

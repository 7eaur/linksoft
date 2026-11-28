<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Translate\BaseTranslateService;

class TranslateAPISettingController extends Controller
{
    public function __construct(private BaseTranslateService $translator)
    {
    }

    public function translateAPISetting()
    {
        return view('admin.translate_controls.index', ['configured' => $this->translator->isConfigured()]);
    }

    public function translateAPISettingEdit($method)
    {
        abort_unless($method === 'azure', 404);
        return view('admin.translate_controls.translate_api_config', ['configured' => $this->translator->isConfigured()]);
    }

    public function translateAPISettingUpdate($method)
    {
        return $this->externalConfiguration($method);
    }

    public function translateSetAsDefault($method)
    {
        return $this->externalConfiguration($method);
    }

    private function externalConfiguration(string $method)
    {
        abort_unless($method === 'azure', 404);
        return redirect()->route('admin.translate.api.config.edit', $method)
            ->with('warning', __('Translation settings are managed by hosting environment variables.'));
    }
}

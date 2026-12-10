<?php

namespace App\Translation;

use App\Services\LocalizationService;
use Illuminate\Contracts\Translation\Loader;

class CatalogLoader implements Loader
{
    public function __construct(private Loader $files, private LocalizationService $catalogs)
    {
    }

    public function load($locale, $group, $namespace = null)
    {
        if ($group === '*' && $namespace === '*') {
            $lines = $locale === 'en' ? [] : $this->files->load($locale, $group, $namespace);

            return $this->catalogs->applyOverrides($locale, $lines);
        }

        if ($locale === 'en' && ($namespace === null || $namespace === '*')) {
            $published = $this->catalogs->englishApplicationGroup($group);
            if ($published !== null) {
                return $published;
            }
        }

        return $this->files->load($locale, $group, $namespace);
    }

    public function addNamespace($namespace, $hint)
    {
        $this->files->addNamespace($namespace, $hint);
    }

    public function addJsonPath($path)
    {
        $this->files->addJsonPath($path);
    }

    public function namespaces()
    {
        return $this->files->namespaces();
    }
}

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
        $lines = $this->files->load($locale, $group, $namespace);

        return $group === '*' && $namespace === '*'
            ? $this->catalogs->applyOverrides($locale, $lines)
            : $lines;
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

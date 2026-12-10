<?php

namespace App\Console\Commands;

use App\Services\LocalizationService;
use Illuminate\Console\Command;

class PublishEnglishCatalog extends Command
{
    protected $signature = 'localization:publish-english';

    protected $description = 'Publish the reviewed English application translations to the database';

    public function handle(LocalizationService $catalogs): int
    {
        $catalogs->publishBundledEnglish();
        $this->info('The English catalog has been published. Existing keyword overrides were preserved.');

        return self::SUCCESS;
    }
}

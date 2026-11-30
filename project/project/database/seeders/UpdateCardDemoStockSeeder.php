<?php

namespace Database\Seeders;

use App\Models\BasicControl;
use App\Models\Card;
use App\Models\CardService;
use App\Models\Code;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateCardDemoStockSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(__DIR__ . '/data/update-card-demo.json'), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($catalog) {
            BasicControl::orderBy('id')->lockForUpdate()->firstOrFail();
            // Delivery deletes codes from inventory, but keeps them in the order detail.
            $delivered = [];
            foreach (DB::table('order_details')->where('card_codes', 'like', '%DEMO-ONLY-%')->pluck('card_codes') as $json) {
                foreach (json_decode($json, true) ?? [] as $code) {
                    $delivered[$code] = true;
                }
            }
            foreach ($catalog['categories'] as $section) {
                if ($section['type'] !== 'card') {
                    continue;
                }
                foreach ($section['products'] as $item) {
                    $card = Card::select('cards.*')->where('slug', slug($item['name']))->firstOrFail();
                    foreach ($item['variants'] as $position => $variant) {
                        $service = $card->services()->where('name', $variant['name'])->firstOrFail();
                        for ($number = 1; $number <= 5; $number++) {
                            $passcode = sprintf('DEMO-ONLY-%s-%02d-%04d', strtoupper($item['slug']), $position + 1, $number);
                            if (isset($delivered[$passcode])) {
                                continue;
                            }
                            Code::firstOrCreate([
                                'codeable_type' => CardService::class, 'codeable_id' => $service->id, 'passcode' => $passcode,
                            ], ['status' => 1]);
                        }
                    }
                }
            }
        });
    }
}

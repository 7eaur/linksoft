<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $hidden = ['name_ar', 'name_en'];

    public function translatedName(): ?string
    {
        $column = match (app()->getLocale()) {
            'ar' => 'name_ar',
            'en' => 'name_en',
            default => null,
        };
        $name = $column === null ? null : $this->getAttribute($column);

        return is_string($name) && trim($name) !== '' ? $name : null;
    }

    public function forPublicApi(): self
    {
        // Keep the existing JSON shape, and never write a display value back to storage.
        $campaign = clone $this;
        if (($name = $this->translatedName()) !== null) {
            $campaign->name = $name;
        }

        return $campaign;
    }
}

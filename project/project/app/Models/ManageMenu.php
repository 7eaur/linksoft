<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageMenu extends Model
{
    use HasFactory;

    protected $fillable = ['menu_section', 'menu_items'];
    protected $casts = ['menu_items' => 'array'];

    protected static function boot()
    {
        parent::boot();
        static::saved(fn (self $menu) => \Cache::forget(self::cacheKey($menu->theme, $menu->menu_section)));
        static::deleted(fn (self $menu) => \Cache::forget(self::cacheKey($menu->theme, $menu->menu_section)));
    }

    public static function cacheKey(string $theme, string $section): string
    {
        return "store-menu:$theme:$section";
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'language_id',
        'name',
        'subject',
        'template_key',
        'short_keys',
        'email',
        'sms',
        'in_app',
        'push',
        'status',
        'notify_for',
        'lang_code',
        'email_from'
    ];

    protected $casts = [
        'short_keys' => 'array',
        'status' => 'array',
    ];

    public static function forRecipient(?string $key, int $audience, ?int $languageId = null): ?self
    {
        $languages = Language::query()->where('status', 1);
        $preferred = (clone $languages)->whereKey($languageId ?? Language::preferredId())->value('id');
        $english = (clone $languages)->where('short_name', 'en')->value('id');
        $default = (clone $languages)->where('default_status', 1)->value('id');
        $ids = array_values(array_unique(array_filter([$preferred, $english, $default])));

        if ($ids === []) {
            return null;
        }

        return static::query()->where('template_key', $key)->where('notify_for', $audience)
            ->whereIn('language_id', $ids)
            ->orderByRaw('FIELD(language_id, ' . implode(', ', array_fill(0, count($ids), '?')) . ')', $ids)
            ->orderBy('id')
            ->first();
    }
}

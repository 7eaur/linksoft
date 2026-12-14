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

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function deliveryLocale(): string
    {
        $locale = $this->language?->short_name;

        return $locale === 'en' ? 'en' : 'ar';
    }

    public static function forRecipient(?string $key, int $audience, ?int $languageId = null): ?self
    {
        $languages = Language::query()->where('status', 1)->whereIn('short_name', ['ar', 'en']);
        $preferred = $languageId === null ? null : (clone $languages)->whereKey($languageId)->value('id');
        $arabic = (clone $languages)->where('short_name', 'ar')->orderBy('id')->value('id');
        $english = (clone $languages)->where('short_name', 'en')->orderBy('id')->value('id');
        $ids = array_values(array_unique(array_filter([$preferred, $arabic, $english])));

        if ($ids === []) {
            return null;
        }

        $order = 'CASE language_id ';
        foreach ($ids as $rank => $unused) {
            $order .= 'WHEN ? THEN ' . $rank . ' ';
        }
        $order .= 'ELSE ' . count($ids) . ' END';

        return static::query()->with('language:id,short_name')->where('template_key', $key)->where('notify_for', $audience)
            ->whereIn('language_id', $ids)
            ->orderByRaw($order, $ids)
            ->orderBy('id')
            ->first();
    }
}

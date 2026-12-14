<?php

namespace App\Services;

use App\Models\Language;
use App\Models\NotificationTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LocalizedNotificationEditor
{
    private const CHANNELS = [
        'email' => ['email_template', 'mail_status', 'mail'],
        'sms' => ['sms_template', 'sms_status', 'sms'],
        'in_app' => ['in_app_notification_template', 'in_app_status', 'in_app'],
        'push' => ['push_notification_template', 'push_status', 'push'],
    ];

    public function save(Request $request, int $anchorId, int $languageId, string $channel): void
    {
        [$bodyInput, $statusInput, $statusKey] = self::CHANNELS[$channel];
        $rules = [
            'language_id' => ['sometimes', 'integer', 'in:' . $languageId],
            "name.$languageId" => ['required', 'string', 'max:255'],
            "$bodyInput.$languageId" => ['required', 'string', 'max:30000'],
            $statusInput => ['nullable', 'integer', 'in:0,1'],
        ];
        if ($channel === 'email') {
            $rules["subject.$languageId"] = ['required', 'string', 'max:200'];
            $rules["email_from.$languageId"] = ['required', 'string', 'max:100'];
        }
        $values = $request->validate($rules);
        $body = trim(strip_tags($values[$bodyInput][$languageId]));
        if ($body === '') {
            throw ValidationException::withMessages([
                "$bodyInput.$languageId" => __('validation.required', ['attribute' => __('Message')]),
            ]);
        }

        DB::transaction(function () use ($anchorId, $languageId, $channel, $statusInput, $statusKey, $values, $bodyInput, $body) {
            // Writes for each locale are serialized, including first creation of a variant.
            $language = Language::whereKey($languageId)->whereIn('short_name', LocalizationService::CORE)->lockForUpdate()->firstOrFail();
            $anchor = NotificationTemplate::findOrFail($anchorId);
            $rows = NotificationTemplate::where('template_key', $anchor->template_key)
                ->where('notify_for', $anchor->notify_for)->where('language_id', $languageId)
                ->lockForUpdate()->get();
            if ($rows->count() > 1) {
                throw ValidationException::withMessages([
                    "$bodyInput.$languageId" => __('Something went wrong, Please try again later.'),
                ]);
            }

            $target = $rows->first();
            $this->assertPlaceholders($target?->{$channel} ?? $anchor->{$channel}, $body, "$bodyInput.$languageId");
            if ($target === null) {
                $target = new NotificationTemplate([
                    'template_key' => $anchor->template_key, 'notify_for' => $anchor->notify_for,
                    'language_id' => $languageId, 'short_keys' => $anchor->short_keys ?? [],
                    'status' => ['mail' => 0, 'sms' => 0, 'in_app' => 0, 'push' => 0],
                ]);
            }

            $target->name = $values['name'][$languageId];
            $target->lang_code = $language->short_name;
            $target->{$channel} = $body;
            if (array_key_exists($statusInput, $values)) {
                $target->status = array_replace($target->status ?? [], [$statusKey => (int) $values[$statusInput]]);
            }

            if ($channel === 'email') {
                $subject = $values['subject'][$languageId];
                $this->assertPlaceholders($target->subject ?? $anchor->subject, $subject, "subject.$languageId");
                $target->subject = $subject;
                $target->email_from = $values['email_from'][$languageId];
            }

            $target->saveOrFail();
        });
    }

    private function assertPlaceholders(?string $current, string $next, string $field): void
    {
        if ($current === null || trim($current) === '') {
            return;
        }
        $tokens = static function (string $text): array {
            preg_match_all('/\[\[[a-zA-Z0-9_.-]+\]\]|\{\{[a-zA-Z0-9_.-]+\}\}/', $text, $matches);
            $set = array_values(array_unique($matches[0]));
            sort($set);

            return $set;
        };

        if ($tokens($current) !== $tokens($next)) {
            throw ValidationException::withMessages([$field => __('Keep the original placeholders and markup.')]);
        }
    }
}

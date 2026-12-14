<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BODY = 'You request for payout amount [[amount]] [[currency]] has been approved . Transaction: #[[transaction]]';
    private const SHORT_KEYS = ['amount' => 'Received Amount', 'currency' => 'Transfer Currency', 'transaction' => 'Transaction Number'];
    private const ENABLED = ['mail' => '1', 'sms' => '1', 'in_app' => '1', 'push' => '1'];

    public function up(): void
    {
        DB::transaction(function () {
            $english = DB::table('languages')->where('short_name', 'en')->value('id');
            if ($english === null) {
                return;
            }
            $templates = DB::table('notification_templates')->where('language_id', $english)->where('notify_for', 0);
            $resets = (clone $templates)->where('template_key', 'PASSWORD_RESET')->lockForUpdate()->get();
            $payout = (clone $templates)->where('template_key', 'PAYOUT_APPROVED')->where('email', self::BODY)->exists();

            if (!$payout || !$resets->contains(fn ($record) =>
                str_contains((string) $record->email, '[[message]]') &&
                array_key_exists('message', json_decode($record->short_keys ?? '', true) ?? []))) {
                return;
            }

            foreach ($resets as $record) {
                if ($record->name !== 'Password Reset' || $record->subject !== 'Reset Your Password'
                    || $record->email !== self::BODY || $record->sms !== self::BODY
                    || $record->in_app !== self::BODY || $record->push !== self::BODY
                    || json_decode($record->short_keys ?? '', true) !== self::SHORT_KEYS
                    || json_decode($record->status ?? '', true) !== self::ENABLED) {
                    continue;
                }

                // Preserve the row and its wording for review, but do not dispatch it as a password reset.
                $archiveKey = 'LEGACY_RESET_PAYOUT_DUPLICATE';
                if ((clone $templates)->where('template_key', $archiveKey)->exists()) {
                    return;
                }
                DB::table('notification_templates')->where('id', $record->id)->update([
                    'template_key' => $archiveKey,
                    'status' => json_encode(array_fill_keys(array_keys(self::ENABLED), '0'), JSON_THROW_ON_ERROR),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Do not restore an incorrect dispatch key or overwrite subsequent operator changes.
    }
};

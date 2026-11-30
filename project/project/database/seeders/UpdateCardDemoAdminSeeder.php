<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\BasicControl;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateCardDemoAdminSeeder extends Seeder
{
    public function run(): void
    {
        $hash = getenv('DEMO_ADMIN_PASSWORD_HASH') ?: '';
        if ((password_get_info($hash)['algoName'] ?? '') !== 'bcrypt') {
            throw new \RuntimeException('A bcrypt DEMO_ADMIN_PASSWORD_HASH is required.');
        }
        DB::transaction(function () use ($hash) {
            BasicControl::orderBy('id')->lockForUpdate()->firstOrFail();
            $admin = Admin::firstOrNew(['username' => 'admin']);
            if (!$admin->exists) {
                $admin->name = 'مدير المتجر';
                $admin->email = 'admin@example.invalid';
            }
            $admin->password = $hash;
            $admin->status = 1;
            $admin->role_id = null;
            $admin->remember_token = null;
            $admin->save();
        });
    }
}

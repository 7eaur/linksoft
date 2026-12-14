<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocalizedWalletAvailabilityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_wallet_without_gateway_explains_unavailability_without_opening_a_payment_dialog(): void
    {
        DB::table('gateways')->update(['status' => 0]);
        $id = DB::table('users')->insertGetId([
            'firstname' => 'Wallet', 'lastname' => 'Fixture', 'username' => 'wallet_ui_fixture',
            'email' => 'wallet-ui@example.test', 'status' => 1, 'active_dashboard' => 'daybreak',
            'email_verification' => 1, 'sms_verification' => 1, 'two_fa_verify' => 1, 'identity_verify' => 2,
        ]);
        $user = User::findOrFail($id);
        foreach (['daybreak', 'nightfall'] as $dashboard) {
            $user->update(['active_dashboard' => $dashboard]);
            foreach (['ar' => 'لا تتوفر طرق دفع حاليًا.', 'en' => 'No payment methods are currently available.'] as $locale => $text) {
                $this->actingAs($user, 'web')->withSession(['lang' => $locale])->get(route('user.add.fund'))
                    ->assertOk()->assertSee($text)->assertDontSee('id="staticBackdrop"', false)
                    ->assertDontSee('id="paymentForm"', false);
            }
        }
    }
}

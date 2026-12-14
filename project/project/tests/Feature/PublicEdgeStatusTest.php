<?php

namespace Tests\Feature;

use App\Models\PageDetail;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PublicEdgeStatusTest extends TestCase
{
    public function test_blog_details_without_slug_is_404(): void
    {
        $this->get('/blog-details')->assertNotFound();
    }

    public function test_supported_currency_unknown_gateway_is_404(): void
    {
        $this->get('/supported-currency?gateway=999999')->assertNotFound();
    }

    public function test_storefront_content_failure_shows_localized_500_not_installation_or_exception_text(): void
    {
        config(['app.debug' => false]);
        $event = 'eloquent.retrieved: ' . PageDetail::class;
        Event::listen($event, fn () => throw new \RuntimeException('INTERNAL-FIXTURE-DETAIL-NOT-FOR-VISITORS'));
        try {
            foreach (['light', 'dark'] as $theme) {
                $this->withSession(['lang' => 'ar'])->get('/?theme=' . $theme)->assertStatus(500)
                    ->assertSee('خطأ داخلي في الخادم')->assertDontSee('INTERNAL-FIXTURE-DETAIL-NOT-FOR-VISITORS');
                $this->withSession(['lang' => 'en'])->get('/?theme=' . $theme)->assertStatus(500)
                    ->assertSee('Internal Server Error')->assertDontSee('INTERNAL-FIXTURE-DETAIL-NOT-FOR-VISITORS');
            }
        } finally {
            Event::forget($event);
        }
    }

    public function test_admin_dashboard_requires_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin');
    }
}

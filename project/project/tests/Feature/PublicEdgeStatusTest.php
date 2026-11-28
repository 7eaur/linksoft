<?php

namespace Tests\Feature;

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

    public function test_admin_dashboard_requires_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin');
    }
}

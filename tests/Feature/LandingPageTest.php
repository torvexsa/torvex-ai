<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_seeded_torvexsa_data(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Torvexsa');
        $response->assertSee('INC-4092');
        $response->assertSee('NeMo Agent Toolkit');
        $response->assertSee('Tharunika Yazhini');
    }

    public function test_demo_request_can_be_submitted(): void
    {
        $response = $this->postJson('/demo-request', [
            'name' => 'Test SRE Lead',
            'email' => 'sre@example.com',
            'company' => 'CloudOps Ltd',
            'plan_interest' => 'Professional',
            'message' => 'Interested in incident lifecycle tracking.',
        ]);

        $response->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('demo_requests', [
            'email' => 'sre@example.com',
            'company' => 'CloudOps Ltd',
        ]);
    }

    public function test_newsletter_subscription_can_be_submitted(): void
    {
        $response = $this->postJson('/newsletter', [
            'email' => 'updates@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'updates@example.com',
        ]);
    }
}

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
        $response->assertSee('TorReliOps');
        $response->assertSee('Keep Cloud Operations');
        $response->assertSee('INC-4092');
        $response->assertSee('Daniel Morgan');
        $response->assertSee('$49');
        $response->assertSee('Tharunika Yazhini');
        $response->assertSee('https://www.facebook.com/Torvexsa/');
        $response->assertSee('https://medium.com/@torvexsa./');
        $response->assertSee('https://www.youtube.com/@Torvexsa');
        $response->assertSee('https://www.linkedin.com/company/torvexsa/');
        $response->assertSee('rel="nofollow noopener noreferrer"', false);
        $response->assertSee('images/favicon.svg');
        $response->assertSee('images/logo.svg');
        $response->assertSee('images/testimonials/daniel-morgan.svg');
        $response->assertDontSee('id="nvidia-showcase"');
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

    public function test_vexai_demo_page_and_migration_runner_render(): void
    {
        $this->get('/vexai-v1')
            ->assertStatus(200)
            ->assertSee('VexAI v1 Chat')
            ->assertSee('NeMo Agent Toolkit');

        $this->get('/system/migrations')
            ->assertStatus(200)
            ->assertSee('cPanel Migration Runner')
            ->assertSee('Run Pending Migrations');
    }
}

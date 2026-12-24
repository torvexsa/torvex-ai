<?php

namespace Tests\Feature;

use App\Models\Incident;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_and_view_dashboard_overview(): void
    {
        $this->seed();

        $this->get('/login')->assertStatus(200)->assertSee('Sign in to Torvexsa');

        $response = $this->post('/login', [
            'email' => 'tharunika@torvexsa.net',
            'password' => 'Torvexsa@2026',
        ]);

        $response->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Operations Overview')
            ->assertSee('Edge API Gateway');
    }

    public function test_authenticated_user_can_manage_services_incidents_events_and_reports(): void
    {
        $this->seed();
        $user = User::where('email', 'tharunika@torvexsa.net')->firstOrFail();
        $this->actingAs($user);

        // 1. Service Registry
        $this->post('/dashboard/services', [
            'name' => 'Billing Webhook Relay',
            'category' => 'Integrations',
            'criticality' => 'tier-2',
            'status' => 'operational',
            'uptime_pct' => 99.95,
        ])->assertRedirect();

        $service = Service::where('name', 'Billing Webhook Relay')->firstOrFail();
        $this->assertDatabaseHas('audit_logs', ['action' => 'service.created', 'entity_id' => $service->id]);

        // 2. Incident Management & Notes
        $this->post('/dashboard/incidents', [
            'title' => 'Webhook delivery timeout',
            'service_id' => $service->id,
            'severity' => 'sev-2',
            'priority' => 'p2',
            'alert_reference' => 'ALT-WH-101',
        ])->assertRedirect();

        $incident = Incident::where('title', 'Webhook delivery timeout')->firstOrFail();

        $this->post("/dashboard/incidents/{$incident->id}/notes", [
            'note_type' => 'investigation',
            'body' => 'Checked downstream retry queue.',
        ])->assertRedirect();

        $this->assertDatabaseHas('incident_notes', ['incident_id' => $incident->id]);

        // 3. Operational Events
        $this->post('/dashboard/events', [
            'event_type' => 'deployment',
            'title' => 'Billing Webhook Relay v1.2.0',
            'service_id' => $service->id,
            'version_or_ref' => 'v1.2.0',
        ])->assertRedirect();

        $this->assertDatabaseHas('operational_events', ['title' => 'Billing Webhook Relay v1.2.0']);

        // 4. Reliability Reports & CSV Export
        $this->post('/dashboard/reports', [
            'title' => 'Weekly SRE Review',
            'report_period' => 'Week 52',
        ])->assertRedirect();

        $this->assertDatabaseHas('reliability_reports', ['title' => 'Weekly SRE Review']);

        $csv = $this->get('/dashboard/reports/export-csv');
        $csv->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('content-type'));
    }
}

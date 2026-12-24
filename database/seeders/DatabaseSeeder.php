<?php

namespace Database\Seeders;

use App\Models\Environment;
use App\Models\Incident;
use App\Models\Service;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'tharunika@torvexsa.net'],
            [
                'name' => 'Tharunika Yazhini',
                'password' => Hash::make('Torvexsa@2026'),
                'role' => 'admin',
                'job_title' => 'Founder & Principal SRE',
                'phone' => '+94 75 313 8691',
                'is_active' => true,
            ]
        );

        $responder = User::updateOrCreate(
            ['email' => 'sre.oncall@torvexsa.net'],
            [
                'name' => 'Aarav Nair',
                'password' => Hash::make('Torvexsa@2026'),
                'role' => 'responder',
                'job_title' => 'Staff Incident Commander',
                'phone' => '+1 253 349 9538',
                'is_active' => true,
            ]
        );

        $coreTeam = Team::updateOrCreate(
            ['slug' => 'platform-sre'],
            [
                'name' => 'Platform SRE',
                'description' => 'Core cloud infrastructure, gateway routing, and high-availability services.',
                'on_call_channel' => '#sre-war-room',
                'lead_user_id' => $admin->id,
            ]
        );

        $dataTeam = Team::updateOrCreate(
            ['slug' => 'data-pipeline-ops'],
            [
                'name' => 'Data Pipeline Ops',
                'description' => 'Telemetry storage, relational clusters, and reliability analytics.',
                'on_call_channel' => '#data-incidents',
                'lead_user_id' => $responder->id,
            ]
        );

        $prod = Environment::updateOrCreate(
            ['slug' => 'production-us-west'],
            [
                'name' => 'Production (US-West)',
                'tier' => 'production',
                'region' => 'us-west-2',
                'description' => 'Primary customer-facing production cluster.',
            ]
        );

        $staging = Environment::updateOrCreate(
            ['slug' => 'staging-eu-central'],
            [
                'name' => 'Staging (EU-Central)',
                'tier' => 'staging',
                'region' => 'eu-central-1',
                'description' => 'Pre-production verification and canary environment.',
            ]
        );

        $gateway = Service::updateOrCreate(
            ['slug' => 'edge-api-gateway'],
            [
                'name' => 'Edge API Gateway',
                'category' => 'Ingress & Routing',
                'criticality' => 'tier-1',
                'status' => 'operational',
                'uptime_pct' => 99.99,
                'team_id' => $coreTeam->id,
                'environment_id' => $prod->id,
                'owner_user_id' => $admin->id,
                'description' => 'Global API ingress, TLS termination, and rate-limiting layer.',
                'dependency_notes' => 'Depends on Auth Token Service and Redis Cluster.',
            ]
        );

        $ledger = Service::updateOrCreate(
            ['slug' => 'primary-ledger-db'],
            [
                'name' => 'Primary Ledger DB',
                'category' => 'Database Cluster',
                'criticality' => 'tier-1',
                'status' => 'operational',
                'uptime_pct' => 99.97,
                'team_id' => $dataTeam->id,
                'environment_id' => $prod->id,
                'owner_user_id' => $responder->id,
                'description' => 'Multi-AZ relational database storing transactional state.',
                'dependency_notes' => 'Read replicas in us-west-2b and us-west-2c.',
            ]
        );

        $worker = Service::updateOrCreate(
            ['slug' => 'async-event-worker'],
            [
                'name' => 'Async Event Worker',
                'category' => 'Compute & Queues',
                'criticality' => 'tier-2',
                'status' => 'degraded',
                'uptime_pct' => 99.84,
                'team_id' => $coreTeam->id,
                'environment_id' => $staging->id,
                'owner_user_id' => $responder->id,
                'description' => 'Background worker fleet processing webhook and audit events.',
                'dependency_notes' => 'Consumes from RabbitMQ Event Bus.',
            ]
        );

        Incident::updateOrCreate(
            ['incident_code' => 'INC-4092'],
            [
                'title' => 'Elevated p99 latency on Edge API Gateway',
                'description' => 'Regional ingress nodes reported 420ms p99 spike following TLS certificate rotation.',
                'service_id' => $gateway->id,
                'environment_id' => $prod->id,
                'severity' => 'sev-2',
                'priority' => 'p2',
                'status' => 'resolved',
                'alert_reference' => 'ALT-GW-9921',
                'reported_by' => $responder->id,
                'assigned_to' => $admin->id,
                'detected_at' => now()->subHours(5),
                'acknowledged_at' => now()->subHours(5)->addMinutes(2),
                'resolved_at' => now()->subHours(4)->addMinutes(40),
                'resolution_summary' => 'Rolled back OCSP stapling cache TTL and drained stale edge pods.',
                'root_cause' => 'OCSP responder timeout during automated cert refresh.',
            ]
        );

        Incident::updateOrCreate(
            ['incident_code' => 'INC-4093'],
            [
                'title' => 'Primary Ledger DB replica lag threshold',
                'description' => 'Read replica lag crossed 1.8s during batch analytics export.',
                'service_id' => $ledger->id,
                'environment_id' => $prod->id,
                'severity' => 'sev-3',
                'priority' => 'p3',
                'status' => 'monitoring',
                'alert_reference' => 'ALT-DB-3104',
                'reported_by' => $admin->id,
                'assigned_to' => $responder->id,
                'detected_at' => now()->subHours(2),
                'acknowledged_at' => now()->subHours(2)->addMinutes(4),
                'resolution_summary' => 'Throttled analytical read batch size; lag returned below 200ms.',
            ]
        );

        Incident::updateOrCreate(
            ['incident_code' => 'INC-4094'],
            [
                'title' => 'Async Event Worker queue depth spike',
                'description' => 'Staging worker pool saturated after schema migration replay.',
                'service_id' => $worker->id,
                'environment_id' => $staging->id,
                'severity' => 'sev-2',
                'priority' => 'p2',
                'status' => 'investigating',
                'alert_reference' => 'ALT-WK-7780',
                'reported_by' => $responder->id,
                'assigned_to' => $responder->id,
                'detected_at' => now()->subMinutes(28),
                'acknowledged_at' => now()->subMinutes(25),
            ]
        );

        DB::table('operational_events')->insertOrIgnore([
            [
                'event_type' => 'deployment',
                'title' => 'Edge API Gateway v4.18.2 rollout',
                'description' => 'Canary and full production rollout across us-west-2.',
                'service_id' => $gateway->id,
                'environment_id' => $prod->id,
                'performed_by' => $admin->id,
                'version_or_ref' => 'v4.18.2',
                'occurred_at' => now()->subHours(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'event_type' => 'config_change',
                'title' => 'Connection pool limit tuned to 250',
                'description' => 'Adjusted PgBouncer max_client_conn for peak traffic window.',
                'service_id' => $ledger->id,
                'environment_id' => $prod->id,
                'performed_by' => $responder->id,
                'version_or_ref' => 'CFG-882',
                'occurred_at' => now()->subHours(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

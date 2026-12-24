<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_code', 30)->unique(); // e.g., INC-2048
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('severity', 20)->default('sev-2'); // sev-1, sev-2, sev-3, sev-4
            $table->string('priority', 20)->default('p2'); // p1, p2, p3, p4
            $table->string('status', 30)->default('investigating'); // open, investigating, identified, monitoring, resolved
            $table->string('alert_reference', 120)->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('detected_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_summary')->nullable();
            $table->text('root_cause')->nullable();
            $table->timestamps();
        });

        Schema::create('incident_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('note_type', 40)->default('investigation'); // investigation, handoff, mitigation, resolution
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('operational_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 40); // deployment, maintenance, config_change, observation
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('incident_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('version_or_ref', 80)->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reliability_observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->date('period_date');
            $table->decimal('availability_pct', 5, 2)->default(99.95);
            $table->unsignedInteger('incident_count')->default(0);
            $table->unsignedInteger('mttr_minutes')->default(0);
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('reliability_reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('report_period', 60);
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metrics_snapshot')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 80);
            $table->string('entity_type', 80);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reliability_reports');
        Schema::dropIfExists('reliability_observations');
        Schema::dropIfExists('operational_events');
        Schema::dropIfExists('incident_notes');
        Schema::dropIfExists('incidents');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Core API');
            $table->string('criticality', 30)->default('tier-1'); // tier-1, tier-2, tier-3
            $table->string('status', 30)->default('operational'); // operational, degraded, outage, maintenance
            $table->decimal('uptime_pct', 5, 2)->default(99.98);
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('description')->nullable();
            $table->text('dependency_notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('infrastructure_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('environment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('component_type', 60); // compute, database, cache, queue, gateway, storage
            $table->string('provider', 60)->default('AWS / Multi-Cloud');
            $table->string('region', 80)->nullable();
            $table->string('status', 30)->default('healthy');
            $table->json('specs')->nullable();
            $table->timestamps();
        });

        Schema::create('service_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->foreignId('depends_on_service_id')->constrained('services')->cascadeOnDelete();
            $table->string('dependency_type', 40)->default('hard'); // hard, soft, async
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['service_id', 'depends_on_service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_dependencies');
        Schema::dropIfExists('infrastructure_components');
        Schema::dropIfExists('services');
    }
};

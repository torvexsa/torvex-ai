<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 40)->default('engineer')->after('password'); // admin, engineer, responder, service_owner
            $table->string('job_title', 100)->nullable()->after('role');
            $table->string('phone', 40)->nullable()->after('job_title');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'job_title', 'phone', 'is_active']);
        });
    }
};

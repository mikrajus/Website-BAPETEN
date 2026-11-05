<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('auth_impersonation_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('actor_id')->comment('ID superadmin pelaku');
            $table->unsignedInteger('target_id')->comment('ID user yang di-impersonate');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('ended_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('reason', 255)->nullable();
            $table->index(['actor_id', 'target_id']);
            $table->index('started_at');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('auth_impersonation_log');
    }
};
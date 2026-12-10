<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_error_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('module', ['POS', 'WAREHOUSE', 'SURAT_JALAN', 'COURIER', 'AUTH', 'GENERAL'])->default('GENERAL')->index();
            $table->enum('severity', ['INFO', 'WARNING', 'ERROR', 'CRITICAL'])->default('ERROR')->index();
            $table->string('endpoint', 500)->nullable();
            $table->string('method', 15)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('message');
            $table->longText('stack_trace')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_error_logs');
    }
};

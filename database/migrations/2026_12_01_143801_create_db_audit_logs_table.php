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
        Schema::create('db_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 100)->index();
            $table->enum('action_type', ['INSERT', 'UPDATE', 'DELETE'])->index();
            $table->unsignedBigInteger('record_id')->nullable()->index();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('db_user', 120)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('db_audit_logs');
    }
};

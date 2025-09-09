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
        Schema::create('deviation_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->string('time_deviation');
            $table->string('deviation');
            $table->string('scheduled_events');            
            $table->string('reasons');
            $table->string('eliminations');
            $table->string('corrective_events');
            $table->string('responsible_user');
            $table->timestamp('due_at')->nullable();
            $table->string('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deviation_reports');
    }
};

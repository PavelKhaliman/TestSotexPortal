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
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->integer('number');
            $table->string('diviation');
            $table->text('elimination');

            $table->timestamp('repair_time')->nullable();
            $table->timestamp('date')->nullable();
            $table->timestamp('downtime')->nullable();
            $table->string('repair_duration')->nullable();
            $table->string('downtime_duration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};

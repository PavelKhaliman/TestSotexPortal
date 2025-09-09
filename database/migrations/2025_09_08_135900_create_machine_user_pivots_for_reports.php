<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deviation_report_machine_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deviation_report_id')->constrained('deviation_reports')->cascadeOnDelete();
            $table->foreignId('machine_user_id')->constrained('machine_users')->cascadeOnDelete();
            $table->unique(['deviation_report_id', 'machine_user_id']);
            $table->timestamps();
        });

        Schema::create('yearly_report_machine_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('yearly_report_id')->constrained('yearly_reports')->cascadeOnDelete();
            $table->foreignId('machine_user_id')->constrained('machine_users')->cascadeOnDelete();
            $table->unique(['yearly_report_id', 'machine_user_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yearly_report_machine_user');
        Schema::dropIfExists('deviation_report_machine_user');
    }
};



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
        Schema::create('machine_machine_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('machine_user_id')->constrained('machine_users')->cascadeOnDelete();
            $table->foreignId('access_category_id')->nullable()->constrained('access_categories')->nullOnDelete();
            $table->unique(['machine_id', 'machine_user_id', 'access_category_id'], 'mmu_machine_user_category_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machine_machine_user');
    }
};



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
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('line');
            $table->string('name_location');
            $table->string('name_machine');
            $table->string('factory_number');
            $table->string('producer');
            $table->integer('year_of_manufacture');
            $table->integer('commissioning');
            $table->text('technical_data');
            $table->integer('count');
            $table->string('nuber_location');
            $table->integer('inventory_number');
            $table->string('access_category');
            $table->text('note');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machines');
    }
};

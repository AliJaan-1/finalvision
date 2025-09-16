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
     Schema::create('staff', function (Blueprint $table) {
    $table->string('staff_id')->primary();
    $table->string('full_name');
    $table->string('phone');
    $table->string('image')->nullable();
    $table->string('cnic')->unique();
    $table->enum('gender', ['male', 'female']);
    $table->date('joining_date');
    $table->date('end_date')->nullable();

    // Shift as enum with 4 types
    $table->enum('shift', ['day_08_20', 'night_20_08', 'day_09_18', 'day_10_19'])->default('day_08_20');

    
    $table->string('designation');
    $table->decimal('salary', 10, 2);
    $table->decimal('salary_deducted', 10, 2)->default(0); // ye nayi column add krdia
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};

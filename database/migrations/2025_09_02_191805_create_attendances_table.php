<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
  Schema::create('attendances', function (Blueprint $table) {
    $table->string('staff_id'); // same as staff table
    $table->date('date');
    $table->time('time_in')->nullable();
    $table->time('time_out')->nullable();
    $table->decimal('working_hours', 5, 2)->nullable();
    $table->string('status')->default('absent'); // absent/present/leave
    $table->boolean('is_late')->default(false);
    $table->boolean('is_overtime')->default(false);
    $table->timestamps();

    $table->foreign('staff_id')->references('staff_id')->on('staff')->onDelete('cascade');
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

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
        Schema::create('monthly_statements', function (Blueprint $table) {
                   $table->id();
            $table->decimal('rent_expense', 12, 2)->default(0);
            $table->decimal('miscellaneous_expense', 12, 2)->default(0);
            $table->decimal('salaries_expense', 12, 2)->default(0);
            $table->decimal('thread_expense', 12, 2)->default(0);
            $table->decimal('electricity_expense', 12, 2)->default(0);
            $table->decimal('calendar_expense', 12, 2)->default(0);
            $table->decimal('total_expenses', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_statements');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fabrics', function (Blueprint $table) {
            $table->id();
            $table->string('wo_number');
            $table->integer('qty')->nullable();
            $table->string('fabric_desc')->nullable();
            $table->string('color')->nullable();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->integer('design_stitch')->nullable();
            $table->decimal('per_yd_panel', 10, 2)->nullable();
            $table->decimal('rate', 10, 2)->nullable();
            $table->decimal('total_amount_unit5', 15, 2)->nullable();
            $table->integer('total_panel')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('gate_pass')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fabrics');
    }
};

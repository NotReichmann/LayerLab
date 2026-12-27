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
        Schema::create('print_quotes', function (Blueprint $table) {
            $table->id();
            $table->char('region_code', 2);
            $table->foreignId('print_model_id')->nullable()->constrained()->nullOnDelete();
            $table->string('model_name', 120);
            $table->string('material_code', 16);
            $table->unsignedTinyInteger('quantity');
            $table->char('currency', 3);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 14, 2);
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->foreign('region_code')->references('code')->on('print_regions')->restrictOnDelete();
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_quotes');
    }
};

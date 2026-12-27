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
        Schema::create('print_region_rates', function (Blueprint $table) {
            $table->id();
            $table->char('region_code', 2);
            $table->string('material_code', 16);
            $table->decimal('unit_price', 12, 2);
            $table->timestamps();

            $table->foreign('region_code')->references('code')->on('print_regions')->cascadeOnDelete();
            $table->unique(['region_code', 'material_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_region_rates');
    }
};

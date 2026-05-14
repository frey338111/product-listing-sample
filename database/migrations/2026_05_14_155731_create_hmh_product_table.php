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
        Schema::create('hmh_product', function (Blueprint $table) {
            $table->integer('product_id', true);
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->integer('category_id')->nullable();
            $table->float('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hmh_product');
    }
};

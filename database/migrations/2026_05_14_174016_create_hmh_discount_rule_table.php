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
        Schema::create('hmh_discount_rule', function (Blueprint $table) {
            $table->integer('rule_id', true);
            $table->string('title', 255);
            $table->enum('rule_type', ['category', 'customer_group']);
            $table->integer('discount');
            $table->boolean('enabled')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hmh_discount_rule');
    }
};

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
        Schema::create('hmh_discount_rule_links', function (Blueprint $table) {
            $table->integer('links_id', true);
            $table->integer('rule_id');
            $table->integer('link_id');

            $table->foreign('rule_id')
                ->references('rule_id')
                ->on('hmh_discount_rule')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hmh_discount_rule_links');
    }
};

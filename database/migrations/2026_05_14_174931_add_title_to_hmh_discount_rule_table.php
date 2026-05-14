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
        if (! Schema::hasTable('hmh_discount_rule') || Schema::hasColumn('hmh_discount_rule', 'title')) {
            return;
        }

        Schema::table('hmh_discount_rule', function (Blueprint $table) {
            $table->string('title', 255)->after('rule_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('hmh_discount_rule') || ! Schema::hasColumn('hmh_discount_rule', 'title')) {
            return;
        }

        Schema::table('hmh_discount_rule', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};

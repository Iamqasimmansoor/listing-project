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
        Schema::table('approve_listing_requests', function (Blueprint $table) {
            $table->string('email', 100)->nullable()->defalut(null)->change();
            $table->string('middlename',100)->nullable()->defalut(null)->change();
            $table->string('phone', 100)->nullable()->defalut(null)->change();
            $table->string('website', 100)->nullable()->defalut(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approve_listing_requests', function (Blueprint $table) {
            //
        });
    }
};

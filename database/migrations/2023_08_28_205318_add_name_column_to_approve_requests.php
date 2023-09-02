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
            $table->string('lastname',100)->after('city_id');
            $table->string('middlename',100)->after('city_id');
            $table->string('firstname',100)->after('city_id');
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

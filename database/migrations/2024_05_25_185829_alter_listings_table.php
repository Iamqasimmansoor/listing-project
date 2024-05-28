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
        Schema::table('listings', function (Blueprint $table) {
            $table->longText('facebook')->nullable()->after('website')->default(null);
            $table->longText('instagram')->nullable()->after('facebook')->default(null);
            $table->longText('twitter')->nullable()->after('instagram')->default(null);
            $table->longText('linkedIn')->nullable()->after('twitter')->default(null);
            $table->longText('maps_location_link')->nullable()->after('linkedIn')->default(null);
            $table->longText('google_schema')->nullable()->after('maps_location_link')->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            //
        });
    }
};

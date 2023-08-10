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
        Schema::table('edit_listing_requests', function (Blueprint $table) {
            $table->string('name')->after('email');
            $table->enum('role', ['self','assistant'])->after('description');
            $table->dropColumn('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('edit_listing_requests', function (Blueprint $table) {
            //
        });
    }
};

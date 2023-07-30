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
        Schema::create('edit_listing_requests', function (Blueprint $table) {
            $table->id();
            $table->string('email', 100);
            $table->string('phone', 100);
            $table->text('url');
            $table->longText('description');
            $table->longText('reason');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edit_listing_requests');
    }
};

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
        Schema::create('approve_listing_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries');
            $table->foreignId('state_id')->constrained('states');
            $table->foreignId('city_id')->constrained('cities');
            $table->string('fullname', 100);
            $table->string('email', 100);
            $table->string('phone', 100);
            $table->string('qualification', 100);
            $table->text('photo');
            $table->longText('bio');
            $table->longText('description');
            $table->longText('total_experience');
            $table->longText('address');
            $table->string('website', 100);
            $table->string('type', 100);
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approve_listing_requests');
    }
};

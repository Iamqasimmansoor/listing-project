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
        Schema::create('queue_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained('countries');
            $table->foreignId('state_id')->constrained('states');
            $table->foreignId('city_id')->constrained('cities');
            $table->string('firstname',100);
            $table->string('middlename',100)->nullable()->defalut(null);
            $table->string('lastname',100)->nullable()->default(null);
            $table->string('fullname', 100);
            $table->string('email', 100)->nullable()->defalut(null);
            $table->string('phone', 100)->nullable()->defalut(null);
            $table->longText('qualification');
            $table->text('photo');
            $table->longText('bio')->nullable()->default(null);
            $table->longText('description');
            $table->longText('total_experience');
            $table->longText('address');
            $table->string('website', 100)->nullable()->defalut(null);
            $table->longText('facebook')->nullable()->default(null);
            $table->longText('instagram')->nullable()->default(null);
            $table->longText('twitter')->nullable()->default(null);
            $table->longText('linkedIn')->nullable()->default(null);
            $table->longText('maps_location_link')->nullable()->default(null);
            $table->longText('google_schema')->nullable()->default(null);
            $table->string('type', 100);
            $table->boolean('sponsored')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_listings');
    }
};

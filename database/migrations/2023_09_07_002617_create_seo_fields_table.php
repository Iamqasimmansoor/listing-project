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
        Schema::create('seo_fields', function (Blueprint $table) {
            $table->id();
            $table->string('page_title',100);
            $table->longText('meta_title')->nullable()->default(null);
            $table->longText('meta_description')->nullable()->default(null);
            $table->longText('meta_keywords')->nullable()->default(null);
            $table->timestamps();
        });
        \App\Models\Seo_field::create([
            'page_title' => 'home'
        ]);
        \App\Models\Seo_field::create([
            'page_title' => 'about'
        ]);
        \App\Models\Seo_field::create([
            'page_title' => 'contact'
        ]);
        \App\Models\Seo_field::create([
            'page_title' => 'blogs'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_fields');
    }
};

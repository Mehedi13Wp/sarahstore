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
    Schema::create('products', function (Blueprint $table) {
        $table->id();

        $table->string('title'); // Product Title (Exact Amazon)
        $table->text('amazon_url'); // Affiliate link
        $table->text('image_url'); // Amazon CDN image

        $table->text('summary')->nullable(); // short summary

        $table->string('feature_1')->nullable();
        $table->string('feature_2')->nullable();
        $table->string('feature_3')->nullable();

        $table->string('badge')->nullable(); // Popular / New / Trending
        $table->integer('display_order')->default(1); // 1–8

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

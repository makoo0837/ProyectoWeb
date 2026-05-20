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
        Schema::create('exhibitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->longText('long_description')->nullable();
            $table->integer('capacity_max');
            $table->decimal('price_adult', 8, 2);
            $table->decimal('price_child', 8, 2);
            $table->decimal('price_senior', 8, 2);
            $table->integer('duration_minutes');
            $table->string('image_main')->nullable();
            $table->json('image_gallery')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0); // ⚠️ Cambiado de "order" (reservado en SQL)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibitions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['rumah', 'apartemen', 'tanah', 'ruko', 'villa', 'kost'])->default('rumah');
            $table->enum('status', ['dijual', 'disewa'])->default('dijual');
            $table->decimal('price', 20, 2);
            $table->string('price_period')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('province');
            $table->string('district')->nullable();
            $table->text('description');
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('floors')->nullable();
            $table->decimal('building_area', 10, 2)->nullable();
            $table->decimal('land_area', 10, 2)->nullable();
            $table->string('certificate')->nullable();
            $table->string('facing')->nullable();
            $table->string('condition')->nullable();
            $table->string('garage')->nullable();
            $table->boolean('is_furnished')->default(false);
            $table->string('whatsapp')->nullable();
            $table->string('contact_name')->nullable();
            $table->json('images')->nullable();
            $table->string('main_image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('views')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};

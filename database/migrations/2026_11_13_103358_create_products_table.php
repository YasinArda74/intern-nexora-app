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
            $table->string('title');
            $table->string('slug');
            $table->string('description');
            $table->string('features');
            $table->decimal('price');
            $table->decimal('discount')->nullable();
            $table->unsignedSmallInteger('category_id');
            $table->unsignedSmallInteger('tag_id');
            $table->unsignedSmallInteger('brand_id')->default(1);
            $table->unsignedSmallInteger('sub_category_id')->nullable();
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

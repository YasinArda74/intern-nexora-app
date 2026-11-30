<?php

use App\Enums\SellerStatusEnum;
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
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('email')->unique();
            $table->string('phone', 20);
            $table->string('city');
            $table->string('district');
            $table->text('address');
            $table->string('tax_number')->unique();
            $table->string('logo_path')->nullable();
            $table->string('company_name');
            $table->string('tax_office');
            $table->text('iban');
            $table->enum('status', SellerStatusEnum::values())->default(SellerStatusEnum::PENDING->value)->index();
            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};

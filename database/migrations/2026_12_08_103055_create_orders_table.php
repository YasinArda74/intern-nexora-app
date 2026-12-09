<?php

use App\Enums\OrderStatusEnum;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', OrderStatusEnum::values())->default(OrderStatusEnum::PLACED->value);
            $table->decimal('total', 10, 2);

            // Seçilen adresin sipariş anındaki kopyası, adres silinse de durur
            $table->string('address_title');
            $table->string('address_city');
            $table->string('address_district');
            $table->text('address_line');
            $table->string('address_phone');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

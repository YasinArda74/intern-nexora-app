<?php

use App\Enums\OrderStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', OrderStatusEnum::values())
                ->default(OrderStatusEnum::PENDING_PAYMENT->value)
                ->change();

            $table->string('payment_token')->nullable()->unique()->after('total');
            $table->string('payment_id')->nullable()->after('payment_token');
            $table->timestamp('paid_at')->nullable()->after('payment_id');
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Satıcı sipariş anındaki haliyle tutulur, ürün başka mağazaya geçse de satır doğru mağazada kalır
            $table->foreignId('seller_id')->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->string('payment_transaction_id')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seller_id');
            $table->dropColumn('payment_transaction_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['payment_token']);
            $table->dropColumn(['payment_token', 'payment_id', 'paid_at']);
        });
    }
};

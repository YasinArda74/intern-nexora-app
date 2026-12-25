<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Older order lines were saved before seller_id existed; take it from the product they point to.
     */
    public function up(): void
    {
        DB::table('order_items')
            ->whereNull('seller_id')
            ->whereNotNull('product_id')
            ->update([
                'seller_id' => DB::table('products')
                    ->whereColumn('products.id', 'order_items.product_id')
                    ->select('seller_id')
                    ->limit(1),
            ]);
    }

    public function down(): void
    {
        //
    }
};

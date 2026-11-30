<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Demo stores in every status so the seller management screens are filled.
     */
    public function run(): void
    {
        Seller::factory(4)->pending()->withOwner()->create();
        Seller::factory(6)->approved()->withOwner(staffCount: 2)->create();
        Seller::factory(2)->rejected()->withOwner()->create();
        Seller::factory()->suspended()->withOwner(staffCount: 1)->create();
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        DB::table('products')->insert([
            [
                'name' => 'Google Pixel 6a',
                'id_category' => 1,
                'qty' => 20,
                'purchase_price' => 1200000,
                'sell_price' => 2000000,
            ],
            [
                'name' => 'iPhone 13',
                'id_category' => 1,
                'qty' => 15,
                'purchase_price' => 8000000,
                'sell_price' => 9500000,
            ],
            [
                'name' => 'Samsung Galaxy A54',
                'id_category' => 1,
                'qty' => 25,
                'purchase_price' => 3500000,
                'sell_price' => 4200000,
            ],
            [
                'name' => 'Xiaomi Redmi Note 12',
                'id_category' => 1,
                'qty' => 30,
                'purchase_price' => 2500000,
                'sell_price' => 3000000,
            ],
            [
                'name' => 'Oppo Reno 8',
                'id_category' => 1,
                'qty' => 18,
                'purchase_price' => 4000000,
                'sell_price' => 4700000,
            ],
            [
                'name' => 'Vivo V25',
                'id_category' => 1,
                'qty' => 22,
                'purchase_price' => 3800000,
                'sell_price' => 4500000,
            ],
            [
                'name' => 'Realme 10 Pro',
                'id_category' => 1,
                'qty' => 28,
                'purchase_price' => 3200000,
                'sell_price' => 3800000,
            ],
            [
                'name' => 'Asus ROG Phone 6',
                'id_category' => 1,
                'qty' => 10,
                'purchase_price' => 9000000,
                'sell_price' => 11000000,
            ],
            [
                'name' => 'Google Pixel 7',
                'id_category' => 1,
                'qty' => 12,
                'purchase_price' => 7000000,
                'sell_price' => 8500000,
            ],
            [
                'name' => 'Samsung Galaxy S22',
                'id_category' => 1,
                'qty' => 14,
                'purchase_price' => 7500000,
                'sell_price' => 9000000,
            ],
            [
                'name' => 'Xiaomi 12T Pro',
                'id_category' => 1,
                'qty' => 16,
                'purchase_price' => 6000000,
                'sell_price' => 7200000,
            ],
            [
                'name' => 'Klevv Bolt V Ddr5 Pc51200 6400Mhz 32Gb (2X16Gb) / Ram Ddr5 32Gb',
                'id_category' => 2,
                'qty' => 16,
                'purchase_price' => 2000000,
                'sell_price' => 19000000,
            ],
        ]);

        DB::table('categories')->insert([
            [
                'category' => 'smartphone',
                'description' => "all smartphone product",
            ],
            [
                'category' => 'computer',
                'description' => "all computer product",
            ],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Order::create([
        'name' => 'Dokep boro',
        'product' => 'Laptop Asus',
        'quantity' => 2,
        'total_price' => 15000000,
        'status' => 'pending'
    ]);

    \App\Models\Order::create([
        'name' => 'Iqbal boloy',
        'product' => 'TV Samsung',
        'quantity' => 5,
        'total_price' => 50000000,
        'status' => 'onprocess'
    ]);

    
    \App\Models\Order::create([
        'name' => 'Iqbal king',
        'product' => 'TV Panasonic',
        'quantity' => 5,
        'total_price' => 5000000,
        'status' => 'finished'
    ]);

    }
}

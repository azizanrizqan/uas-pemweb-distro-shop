<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name'=>'Kaos Distro A','description'=>'Kaos distro keren bahan cotton combed 30s','price'=>120000,'stock'=>50,'image'=>null],
            ['name'=>'Jaket Distro B','description'=>'Jaket hoodie eksklusif','price'=>250000,'stock'=>20,'image'=>null],
            ['name'=>'Topi Snapback','description'=>'Topi keren','price'=>80000,'stock'=>100,'image'=>null],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, ['sku' => strtoupper(Str::random(8))]));
        }
    }
}

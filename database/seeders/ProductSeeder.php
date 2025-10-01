<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Product;

$this->call(ProductSeeder::class);
class ProductSeeder extends Seeder
{
public function run(): void
{
Product::create(['name'=>'Laptop', 'price'=>12000000, 'stock'=>5, 'description'=>'Laptop bagus']);
Product::create(['name'=>'Mouse', 'price'=>150000, 'stock'=>20, 'description'=>'Mouse nyaman']);
Product::create(['name'=>'Keyboard', 'price'=>350000, 'stock'=>10, 'description'=>'Mechanical keyboard']);
}
}
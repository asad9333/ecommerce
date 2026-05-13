<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Electronics', 'Clothing', 'Books', 'Home & Garden', 'Sports'];
        $names = [
            'iPhone 15 Pro', 'Samsung Galaxy S24', 'MacBook Pro M3', 'AirPods Pro 2', 'Sony WH-1000XM5',
            'Nike Air Force 1', 'Adidas Ultraboost', 'Gucci Leather Bag', 'Ray-Ban Sunglasses', 'Rolex Submariner',
            'Harry Potter Complete Series', 'The Da Vinci Code', '1984 by George Orwell', 'Sapiens', 'Atomic Habits',
            'IKEA Billy Bookcase', 'Dyson V15 Vacuum', 'Philips Hue Lights', 'Nespresso Vertuo', 'Traeger Grill',
            'Wilson Tennis Racket', 'Nike Football Cleats', 'Under Armour Running Shoes', 'Callaway Golf Clubs', 'Schwinn Bike'
        ];

        foreach(range(1, 25) as $i) {
            Product::create([
                'name' => $names[$i - 1] ?? 'Awesome Product ' . $i,
                'description' => 'High quality ' . strtolower($names[$i - 1] ?? 'product') . '. Perfect condition, ready to ship.',
                'price' => rand(19, 999) + (rand(0, 99) / 100),
                'stock' => rand(0, 100),
                'image' => null,
                'category' => $categories[array_rand($categories)],
            ]);
        }
    }
}


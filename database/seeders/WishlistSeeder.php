<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Wishlist;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $people = Person::all();
        
        $sampleItems = [
            ['item' => 'Wireless Headphones', 'description' => 'Noise-cancelling Bluetooth headphones', 'price' => 2499.00, 'url' => 'https://example.com/headphones'],
            ['item' => 'Coffee Maker', 'description' => 'Programmable drip coffee maker', 'price' => 1299.00, 'url' => null],
            ['item' => 'Book: "The Midnight Library"', 'description' => 'Bestselling novel by Matt Haig', 'price' => 299.00, 'url' => 'https://example.com/book'],
            ['item' => 'Yoga Mat', 'description' => 'Non-slip exercise mat', 'price' => 399.00, 'url' => null],
            ['item' => 'Smart Watch', 'description' => 'Fitness tracking smartwatch', 'price' => 3999.00, 'url' => 'https://example.com/watch'],
            ['item' => 'Scented Candles Set', 'description' => 'Lavender and vanilla scented candles', 'price' => 249.00, 'url' => null],
            ['item' => 'Bluetooth Speaker', 'description' => 'Portable waterproof speaker', 'price' => 899.00, 'url' => 'https://example.com/speaker'],
            ['item' => 'Cooking Utensils Set', 'description' => 'Stainless steel kitchen utensils', 'price' => 599.00, 'url' => null],
            ['item' => 'Board Game: Ticket to Ride', 'description' => 'Strategy board game for family fun', 'price' => 699.00, 'url' => 'https://example.com/boardgame'],
            ['item' => 'Essential Oils Diffuser', 'description' => 'Ultrasonic aromatherapy diffuser', 'price' => 449.00, 'url' => null],
        ];
        
        foreach ($people->take(3) as $person) {
            $itemsForPerson = collect($sampleItems)->random(rand(2, 4));
            
            foreach ($itemsForPerson as $index => $itemData) {
                Wishlist::create([
                    'person_id' => $person->id,
                    'item' => $itemData['item'],
                    'description' => $itemData['description'],
                    'price' => $itemData['price'],
                    'url' => $itemData['url'],
                    'priority' => $index + 1,
                ]);
            }
        }
    }
}

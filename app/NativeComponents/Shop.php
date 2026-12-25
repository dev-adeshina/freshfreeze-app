<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Shop extends NativeComponent
{
    public string $searchQuery = '';

    public string $selectedCategory = 'all';

    public array $categories = [
        ['id' => 'all', 'name' => 'All'],
        ['id' => 'beef', 'name' => 'Beef'],
        ['id' => 'chicken', 'name' => 'Chicken'],
        ['id' => 'turkey', 'name' => 'Turkey'],
        ['id' => 'fish', 'name' => 'Fish'],
        ['id' => 'packs', 'name' => 'Packs'],
    ];

    public array $products = [
        [
            'id' => 1,
            'name' => 'Boneless Beef',
            'category' => 'Beef',
            'weight' => '1kg',
            'price' => '₦4,500',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=400&h=400&fit=crop',
            'rating' => 4.8,
            'reviews' => 128,
            'badge' => 'Best Seller',
            'frozen' => true,
        ],
        [
            'id' => 2,
            'name' => 'Fresh Chicken',
            'category' => 'Chicken',
            'weight' => '1kg',
            'price' => '₦3,200',
            'image' => 'https://images.unsplash.com/photo-1604906022839-f54fcbb42b48?w=400&h=400&fit=crop',
            'rating' => 4.6,
            'reviews' => 94,
            'badge' => 'Fresh Stock',
            'frozen' => true,
        ],
        [
            'id' => 3,
            'name' => 'Turkey Wings',
            'category' => 'Turkey',
            'weight' => '1kg',
            'price' => '₦3,800',
            'image' => 'https://images.unsplash.com/photo-1630586337155-a2e02e250d83?w=400&h=400&fit=crop',
            'rating' => 4.7,
            'reviews' => 76,
            'badge' => null,
            'frozen' => true,
        ],
        [
            'id' => 4,
            'name' => 'Catfish Steaks',
            'category' => 'Fish',
            'weight' => '1kg',
            'price' => '₦4,200',
            'image' => 'https://images.unsplash.com/photo-1563900677257-fa324a1e022d?w=400&h=400&fit=crop',
            'rating' => 4.9,
            'reviews' => 156,
            'badge' => 'Best Seller',
            'frozen' => true,
        ],
        [
            'id' => 5,
            'name' => 'Owambe Pack',
            'category' => 'Packs',
            'weight' => 'Mixed',
            'price' => '₦145,000',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=400&h=400&fit=crop',
            'rating' => 4.9,
            'reviews' => 203,
            'badge' => 'Party Pack',
            'frozen' => true,
        ],
        [
            'id' => 6,
            'name' => 'Beef Shaki',
            'category' => 'Beef',
            'weight' => '1kg',
            'price' => '₦2,800',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=400&h=400&fit=crop',
            'rating' => 4.5,
            'reviews' => 67,
            'badge' => null,
            'frozen' => true,
        ],
    ];

    public string $sortBy = 'featured';

    public function selectCategory(string $id): void
    {
        $this->selectedCategory = $id;
    }

    public function addToCart(int $productId): void
    {
        $product = collect($this->products)->first(fn ($p) => $p['id'] === $productId);
        if ($product) {
            Dialog::alert(
                title: 'Added to Cart',
                message: "{$product['name']} ({$product['weight']}) added to your cart."
            );
        }
    }

    public function toggleFavourite(int $productId): void
    {
        Dialog::alert(
            title: 'Saved',
            message: 'Product added to your favourites.'
        );
    }

    public function render(): View
    {
        return view('native.shop');
    }
}

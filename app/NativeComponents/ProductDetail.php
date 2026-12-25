<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class ProductDetail extends NativeComponent
{
    public string $weight = '1kg';

    public int $quantity = 1;

    public array $product = [
        'id' => 1,
        'name' => 'Boneless Beef',
        'category' => 'Beef',
        'price' => '₦4,500',
        'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=600&h=600&fit=crop',
        'rating' => 4.8,
        'reviews' => 128,
        'badge' => 'Best Seller',
        'frozen' => true,
        'description' => 'Premium quality boneless beef cuts, deep frozen to lock in freshness. Perfect for stews, grilling and traditional soups. Sourced from trusted local suppliers and prepared under strict quality control.',
        'stock' => 'In Stock',
        'delivery' => 'Same-day delivery available',
    ];

    public array $weights = ['1kg', '2kg', '5kg', '10kg'];

    public array $relatedProducts = [
        [
            'id' => 2,
            'name' => 'Fresh Chicken',
            'category' => 'Chicken',
            'weight' => '1kg',
            'price' => '₦3,200',
            'image' => 'https://images.unsplash.com/photo-1604906022839-f54fcbb42b48?w=400&h=400&fit=crop',
            'rating' => 4.6,
            'reviews' => 94,
            'badge' => 'In Stock',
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
    ];

    public function selectWeight(string $weight): void
    {
        $this->weight = $weight;
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function incrementQuantity(): void
    {
        $this->quantity++;
    }

    public function toggleFavourite(): void
    {
        Dialog::alert(
            title: 'Saved',
            message: "{$this->product['name']} added to your favourites."
        );
    }

    public function addToCart(): void
    {
        Dialog::alert(
            title: 'Added to Cart',
            message: "{$this->product['name']} ({$this->weight} x {$this->quantity}) added to your cart."
        );
        $this->navigate('/cart');
    }

    public function goBack(): void
    {
        $this->back();
    }

    public function total(): string
    {
        $price = (int) preg_replace('/[^\d]/', '', $this->product['price']);

        return '₦'.number_format($price * $this->quantity);
    }

    public function render(): View
    {
        return view('native.product-detail');
    }
}

<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Cart extends NativeComponent
{
    public array $cartItems = [
        [
            'id' => 1,
            'name' => 'Boneless Beef',
            'category' => 'Beef',
            'weight' => '1kg',
            'price' => '₦4,500',
            'originalPrice' => '₦5,000',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=300&h=300&fit=crop',
            'quantity' => 2,
            'frozen' => true,
        ],
        [
            'id' => 2,
            'name' => 'Fresh Chicken',
            'category' => 'Chicken',
            'weight' => '1kg',
            'price' => '₦3,200',
            'originalPrice' => null,
            'image' => 'https://images.unsplash.com/photo-1604906022839-f54fcbb42b48?w=300&h=300&fit=crop',
            'quantity' => 1,
            'frozen' => true,
        ],
    ];

    public string $deliveryAddress = '12 Adeola Street, Bodija, Ibadan, Oyo State';

    public string $selectedDelivery = 'standard'; // standard or express

    public string $selectedPayment = 'transfer'; // transfer, card, cod

    public function decrementQuantity(int $itemId): void
    {
        foreach ($this->cartItems as &$item) {
            if ($item['id'] === $itemId && $item['quantity'] > 1) {
                $item['quantity']--;
                break;
            }
        }
        unset($item);
    }

    public function incrementQuantity(int $itemId): void
    {
        foreach ($this->cartItems as &$item) {
            if ($item['id'] === $itemId) {
                $item['quantity']++;
                break;
            }
        }
        unset($item);
    }

    public function removeItem(int $itemId): void
    {
        $this->cartItems = array_values(array_filter(
            $this->cartItems,
            fn ($i) => $i['id'] !== $itemId
        ));
    }

    public function clearCart(): void
    {
        $this->cartItems = [];
        Dialog::alert(
            title: 'Cart Cleared',
            message: 'Your cart has been emptied.'
        );
    }

    public function selectDelivery(string $type): void
    {
        $this->selectedDelivery = $type;
    }

    public function selectPayment(string $method): void
    {
        $this->selectedPayment = $method;
    }

    public function subtotal(): int
    {
        return array_reduce($this->cartItems, function ($carry, $item) {
            $price = (int) preg_replace('/[^\d]/', '', $item['price']);

            return $carry + ($price * $item['quantity']);
        }, 0);
    }

    public function deliveryFee(): int
    {
        return $this->selectedDelivery === 'standard' ? 1000 : 2000;
    }

    public function total(): int
    {
        return $this->subtotal() + $this->deliveryFee();
    }

    public function proceedToCheckout(): void
    {
        $this->navigate('/checkout');
    }

    public function goBack(): void
    {
        $this->back();
    }

    public function goToShop(): void
    {
        $this->navigate('/shop');
    }

    public function render(): View
    {
        return view('native.cart');
    }
}

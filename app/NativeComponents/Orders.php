<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Orders extends NativeComponent
{
    public string $activeTab = 'active';

    public array $activeOrders = [
        [
            'id' => 'FF-2026-0142',
            'date' => 'Today, 2:15 PM',
            'status' => 'Packed in Cooler Box',
            'statusColor' => 'primary',
            'items' => 'Boneless Beef (1kg) · Fresh Chicken (1kg)',
            'total' => '₦12,200',
            'image' => 'images/products/frozen-beef.jpg',
        ],
        [
            'id' => 'FF-2026-0141',
            'date' => 'Dec 24, 10:30 AM',
            'status' => 'Rider on the Way',
            'statusColor' => 'primary',
            'items' => 'Catfish Steaks (1kg)',
            'total' => '₦4,200',
            'image' => 'images/products/frozen-fish.jpg',
        ],
    ];

    public array $pastOrders = [
        [
            'id' => 'FF-2026-0140',
            'date' => 'Dec 23, 6:45 PM',
            'status' => 'Delivered',
            'statusColor' => 'theme-success',
            'items' => 'Turkey Wings (1kg) · Beef Shaki (1kg)',
            'total' => '₦6,600',
            'image' => 'images/products/turkey-wings.jpg',
        ],
        [
            'id' => 'FF-2026-0139',
            'date' => 'Dec 22, 1:00 PM',
            'status' => 'Delivered',
            'statusColor' => 'theme-success',
            'items' => 'Owambe Pack (Mixed)',
            'total' => '₦145,000',
            'image' => 'images/products/frozen-beef.jpg',
        ],
        [
            'id' => 'FF-2026-0138',
            'date' => 'Dec 20, 8:15 AM',
            'status' => 'Cancelled',
            'statusColor' => 'theme-danger',
            'items' => 'Fresh Chicken (1kg)',
            'total' => '₦3,200',
            'image' => 'images/products/chicken-laps.jpg',
        ],
    ];

    public function selectTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function trackOrder(string $orderId): void
    {
        Dialog::alert(
            title: 'Tracking Order',
            message: "Order {$orderId} is being prepared for delivery."
        );
        $this->navigate('/tracking');
    }

    public function viewDetails(string $orderId): void
    {
        Dialog::alert(
            title: 'Order Details',
            message: "Details for order {$orderId} will be displayed here."
        );
    }

    public function render(): View
    {
        return view('native.orders');
    }
}

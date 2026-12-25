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
            'items' => 'Boneless Beef (1kg) &middot; Fresh Chicken (1kg)',
            'total' => '₦12,200',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=300&h=300&fit=crop',
        ],
        [
            'id' => 'FF-2026-0141',
            'date' => 'Dec 24, 10:30 AM',
            'status' => 'Rider on the Way',
            'statusColor' => 'primary',
            'items' => 'Catfish Steaks (1kg)',
            'total' => '₦4,200',
            'image' => 'https://images.unsplash.com/photo-1563900677257-fa324a1e022d?w=300&h=300&fit=crop',
        ],
    ];

    public array $pastOrders = [
        [
            'id' => 'FF-2026-0140',
            'date' => 'Dec 23, 6:45 PM',
            'status' => 'Delivered',
            'statusColor' => 'theme-success',
            'items' => 'Turkey Wings (1kg) &middot; Beef Shaki (1kg)',
            'total' => '₦6,600',
            'image' => 'https://images.unsplash.com/photo-1630586337155-a2e02e250d83?w=300&h=300&fit=crop',
        ],
        [
            'id' => 'FF-2026-0139',
            'date' => 'Dec 22, 1:00 PM',
            'status' => 'Delivered',
            'statusColor' => 'theme-success',
            'items' => 'Owambe Pack (Mixed)',
            'total' => '₦145,000',
            'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=300&h=300&fit=crop',
        ],
        [
            'id' => 'FF-2026-0138',
            'date' => 'Dec 20, 8:15 AM',
            'status' => 'Cancelled',
            'statusColor' => 'theme-danger',
            'items' => 'Fresh Chicken (1kg)',
            'total' => '₦3,200',
            'image' => 'https://images.unsplash.com/photo-1604906022839-f54fcbb42b48?w=300&h=300&fit=crop',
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

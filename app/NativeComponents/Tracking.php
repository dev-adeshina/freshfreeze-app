<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Tracking extends NativeComponent
{
    public string $orderNumber = 'FF-2026-0142';

    public string $estimatedDelivery = '12:45 PM';

    public array $statusTimeline = [
        ['id' => 1, 'label' => 'Order Confirmed', 'completed' => true, 'active' => false],
        ['id' => 2, 'label' => 'Packed in Cooler Box', 'completed' => true, 'active' => true],
        ['id' => 3, 'label' => 'Rider on the Way', 'completed' => false, 'active' => false],
        ['id' => 4, 'label' => 'Delivered', 'completed' => false, 'active' => false],
    ];

    public array $rider = [
        'name' => 'Adeola Okafor',
        'rating' => 4.9,
        'reviews' => 128,
        'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&h=200&fit=crop',
        'distance' => '1.2 km away',
    ];

    public array $weighingPhotos = [
        ['url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e62c?w=300&h=300&fit=crop', 'label' => 'Boneless Beef', 'time' => '12:15 PM', 'verified' => true],
        ['url' => 'https://images.unsplash.com/photo-1604906022839-f54fcbb42b48?w=300&h=300&fit=crop', 'label' => 'Fresh Chicken', 'time' => '12:18 PM', 'verified' => true],
        ['url' => 'https://images.unsplash.com/photo-1563900677257-fa324a1e022d?w=300&h=300&fit=crop', 'label' => 'Catfish Steaks', 'time' => '12:22 PM', 'verified' => true],
    ];

    public function goBack(): void
    {
        $this->back();
    }

    public function contactSupport(): void
    {
        Dialog::alert(
            title: 'Customer Support',
            message: 'Connecting you to customer support...'
        );
    }

    public function viewFullMap(): void
    {
        Dialog::alert(
            title: 'Full Map',
            message: 'Opening full-screen delivery map...'
        );
    }

    public function callRider(): void
    {
        Dialog::alert(
            title: 'Call Rider',
            message: "Calling {$this->rider['name']}..."
        );
    }

    public function chatRider(): void
    {
        Dialog::alert(
            title: 'Chat with Rider',
            message: "Opening chat with {$this->rider['name']}..."
        );
    }

    public function render(): View
    {
        return view('native.tracking');
    }
}

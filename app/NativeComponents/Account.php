<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Account extends NativeComponent
{
    public string $customerName = 'Adeola Okafor';

    public string $customerPhone = '+234 803 123 4567';

    public string $customerEmail = 'adeola@example.com';

    public array $addresses = [
        ['label' => 'Home', 'address' => '12 Adeola Street, Bodija, Ibadan, Oyo State', 'isDefault' => true],
        ['label' => 'Office', 'address' => '45 Ring Road, Ibadan, Oyo State', 'isDefault' => false],
    ];

    public function goBack(): void
    {
        $this->back();
    }

    public function editProfile(): void
    {
        Dialog::alert(
            title: 'Edit Profile',
            message: 'Profile editing will be available in a future update.'
        );
    }

    public function manageAddresses(): void
    {
        Dialog::alert(
            title: 'Saved Addresses',
            message: 'You have '.count($this->addresses).' saved addresses.'
        );
    }

    public function viewOrderHistory(): void
    {
        $this->navigate('/orders');
    }

    public function paymentPreferences(): void
    {
        Dialog::alert(
            title: 'Payment Preferences',
            message: 'Payment preferences will be available in a future update.'
        );
    }

    public function notificationPreferences(): void
    {
        Dialog::alert(
            title: 'Notification Preferences',
            message: 'Notification preferences will be available in a future update.'
        );
    }

    public function helpSupport(): void
    {
        Dialog::alert(
            title: 'Help & Support',
            message: 'Contact support at support@freshfreeze.com'
        );
    }

    public function aboutFreshFreeze(): void
    {
        Dialog::alert(
            title: 'About FRESH FREEZE',
            message: 'Fresh frozen proteins delivered to your doorstep in Ibadan, Nigeria.'
        );
    }

    public function logout(): void
    {
        Dialog::alert(
            title: 'Logout',
            message: 'Are you sure you want to log out?',
            buttons: ['Cancel', 'Logout'],
        );
    }

    public function render(): View
    {
        return view('native.account');
    }
}

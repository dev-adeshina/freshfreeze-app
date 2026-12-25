<?php

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Facades\Dialog;

class Checkout extends NativeComponent
{
    public string $deliveryAddress = '12 Adeola Street, Bodija, Ibadan, Oyo State';

    public string $selectedDelivery = 'standard';

    public string $selectedPayment = 'transfer';

    public function goBack(): void
    {
        $this->back();
    }

    public function changeAddress(): void
    {
        $this->navigate('/account');
    }

    public function selectDelivery(string $type): void
    {
        $this->selectedDelivery = $type;
    }

    public function selectPayment(string $method): void
    {
        $this->selectedPayment = $method;
    }

    public function deliveryFee(): int
    {
        return $this->selectedDelivery === 'standard' ? 1000 : 2000;
    }

    public function subtotal(): int
    {
        return 12200; // 2 x ₦4,500 beef + 1 x ₦3,200 chicken
    }

    public function total(): int
    {
        return $this->subtotal() + $this->deliveryFee();
    }

    public function placeOrder(): void
    {
        Dialog::alert(
            title: 'Order Placed',
            message: 'Your order has been placed successfully. You can track it in the Orders section.'
        );
        $this->navigate('/tracking');
    }

    public function render(): View
    {
        return view('native.checkout');
    }
}

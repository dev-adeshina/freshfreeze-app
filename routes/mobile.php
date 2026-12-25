<?php

use App\NativeComponents\Account;
use App\NativeComponents\Cart;
use App\NativeComponents\Checkout;
use App\NativeComponents\Home;
use App\NativeComponents\Orders;
use App\NativeComponents\ProductDetail;
use App\NativeComponents\Shop;
use App\NativeComponents\Tracking;
use Illuminate\Support\Facades\Route;

Route::native('/', Home::class);
Route::native('/shop', Shop::class);
Route::native('/product-detail', ProductDetail::class);
Route::native('/cart', Cart::class);
Route::native('/checkout', Checkout::class);
Route::native('/orders', Orders::class);
Route::native('/tracking', Tracking::class);
Route::native('/account', Account::class);

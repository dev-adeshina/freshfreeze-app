<?php

use App\NativeComponents\Home;
use Native\Mobile\Testing\Native;

it('renders the home screen with native components', function () {
    $screen = Native::test(Home::class);
    $screen->assertSee('Shop by Category')
        ->assertSee('Popular Near You')
        ->assertSee('Beef')
        ->assertSee('Chicken')
        ->assertSee('Turkey')
        ->assertSee('Fish')
        ->assertSee('Packs')
        ->assertElement('column', fn (array $node): bool => ($node['ref'] ?? null) === 'home-screen');
});

it('is fully accessible', function () {
    $screen = Native::test(Home::class);
    $screen->assertAccessible();
    expect($screen->accessibilityViolations())->toBe([]);
});

it('navigates to shop when shop nav item is pressed', function () {
    $screen = Native::test(Home::class);
    $screen->tap('nav-shop');
});

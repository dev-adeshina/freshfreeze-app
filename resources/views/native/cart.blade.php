<column ref="cart-screen" fill class="safe-area-top bg-theme-background">
    <scroll-view ref="cart-scroll" class="w-full flex-1">
        <column class="w-full px-4 py-4 gap-4">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <pressable class="w-9 h-9 rounded-lg border border-theme-outline items-center justify-center" @press="goBack">
                    <icon name="chevron.left" class="text-theme-on-surface-variant" :size="18" />
                </pressable>
                <text class="text-[18px] font-bold text-theme-on-background">Your Cart</text>
                <pressable class="w-9 h-9 rounded-lg border border-theme-outline items-center justify-center" @press="clearCart">
                    <icon name="trash" class="text-theme-danger" :size="16" />
                </pressable>
            </row>

            @if (count($cartItems) > 0)

                <!-- Your Items -->
                <text class="text-[18px] font-semibold text-theme-on-background mb-3">Your Items</text>

                @foreach ($cartItems as $item)
                    <row class="w-full items-start gap-2 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                        <image src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" />
                        <column class="flex-1 gap-1 min-w-0">
                            <text class="text-[14px] font-semibold text-theme-on-surface">{{ $item['name'] }}</text>
                            <row class="w-full items-center gap-1">
                                <text class="text-[11px] font-medium text-theme-on-surface-variant">{{ $item['weight'] }} &middot; {{ $item['category'] }}</text>
                                @if ($item['frozen'])
                                    <badge variant="success" class="px-1.5 py-0.5 rounded-lg">
                                        <text class="text-[9px] font-semibold text-theme-on-success">Frozen</text>
                                    </badge>
                                @endif
                            </row>
                            <row class="w-full items-center gap-2">
                                <text class="text-[14px] font-semibold text-theme-on-surface whitespace-nowrap">{{ $item['price'] }}</text>
                                @if ($item['originalPrice'])
                                    <text class="text-[11px] font-medium text-theme-on-surface-variant line-through">{{ $item['originalPrice'] }}</text>
                                @endif
                            </row>
                        </column>
                        <row class="items-center gap-1.5 flex-shrink-0">
                            <pressable class="w-8 h-8 rounded-lg border border-theme-outline items-center justify-center" @press="decrementQuantity({{ $item['id'] }})">
                                <icon name="minus" class="text-theme-on-surface-variant" :size="12" />
                            </pressable>
                            <text class="text-[12px] font-semibold text-theme-on-surface w-5 text-center">{{ $item['quantity'] }}</text>
                            <pressable class="w-8 h-8 rounded-lg border border-theme-outline items-center justify-center" @press="incrementQuantity({{ $item['id'] }})">
                                <icon name="plus" class="text-theme-on-surface-variant" :size="12" />
                            </pressable>
                            <pressable class="w-8 h-8 rounded-lg border border-theme-outline items-center justify-center" @press="removeItem({{ $item['id'] }})">
                                <icon name="trash" class="text-theme-danger" :size="14" />
                            </pressable>
                        </row>
                    </row>
                @endforeach

                <!-- Order Summary -->
                <text class="text-[18px] font-semibold text-theme-on-background mt-4 mb-2">Order Summary</text>
                <column class="w-full gap-1.5 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                    <row class="w-full justify-between">
                        <text class="text-[12px] text-theme-on-surface-variant">Subtotal</text>
                        <text class="text-[12px] font-medium text-theme-on-surface">₦{{ number_format($this->subtotal()) }}</text>
                    </row>
                    <row class="w-full justify-between">
                        <text class="text-[12px] text-theme-on-surface-variant">Delivery Fee</text>
                        <text class="text-[12px] font-medium text-theme-on-surface">₦1,000</text>
                    </row>
                    <divider class="w-full my-2 border-theme-outline" />
                    <row class="w-full justify-between">
                        <text class="text-[14px] font-semibold text-theme-on-surface">Total</text>
                        <text class="text-[14px] font-bold text-theme-price whitespace-nowrap">₦{{ number_format($this->total()) }}</text>
                    </row>
                </column>

            @else

                <!-- Empty cart state -->
                <column class="w-full items-center py-12 text-center">
                    <icon name="cart" class="text-theme-on-surface-variant opacity-30" :size="48" />
                    <text class="text-[18px] font-semibold text-theme-on-background mt-3">Your cart is empty</text>
                    <text class="text-[14px] text-theme-on-surface-variant mt-1">Add some frozen goodies to get started.</text>
                    <button variant="primary" class="mt-6 px-8 h-11 rounded-xl font-semibold" @press="goToShop">
                        Start Shopping
                    </button>
                </column>

            @endif

        </column>
    </scroll-view>

    @if (count($cartItems) > 0)
        <column class="w-full p-4 bg-theme-surface border-t border-theme-outline">
            <button variant="primary" class="w-full h-11 rounded-xl font-semibold" @press="proceedToCheckout">
                Proceed to Checkout
            </button>
        </column>
    @endif

    @include('native.partials.bottom-nav', ['active' => 'cart', 'cartCount' => 2])
</column>

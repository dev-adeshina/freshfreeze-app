<column ref="checkout-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="checkout-scroll" class="w-full">
        <column class="w-full px-4 py-4 gap-5">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <button class="w-10 h-10 rounded-lg border border-theme-outline items-center justify-center" @press="goBack">
                    <icon name="chevron.left" class="text-theme-on-surface-variant" :size="20" />
                </button>
                <text class="text-xl font-bold text-theme-on-background">Checkout</text>
                <image src="images/nativephp-logo.png" alt="FRESH FREEZE" class="w-8 h-8 object-contain" />
            </row>

            <!-- Delivery Address -->
            <text class="text-lg font-semibold text-theme-on-background mb-2">Delivery Address</text>
            <row class="w-full items-start gap-3 p-4 rounded-2xl bg-theme-surface border border-theme-outline cursor-pointer" @press="changeAddress">
                <icon name="location.fill" class="text-theme-brand flex-shrink-0" :size="20" />
                <column class="flex-1 gap-1">
                    <text class="text-[12px] font-medium text-theme-on-surface">Home Address</text>
                    <text class="text-[12px] text-theme-on-surface-variant">{{ $deliveryAddress }}</text>
                    <text class="text-[11px] font-medium text-theme-brand">Change address →</text>
                </column>
            </row>

            <!-- Delivery Options -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-3">Delivery Options</text>

            <button
                ref="delivery-standard"
                class="w-full h-16 rounded-2xl border items-center justify-between px-4"
                :class="$selectedDelivery === 'standard' ? 'border-theme-primary bg-theme-brand-50' : 'border-theme-outline bg-theme-surface'"
                @press="selectDelivery('standard')"
            >
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Standard Delivery</text>
                    <text class="text-[12px] text-theme-on-surface-variant">1–3 hours &middot; ₦1,000</text>
                </column>
                <icon name="checkmark.circle" :class="$selectedDelivery === 'standard' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
            </button>

            <button
                ref="delivery-express"
                class="w-full h-16 rounded-2xl border mt-3 items-center justify-between px-4"
                :class="$selectedDelivery === 'express' ? 'border-theme-primary bg-theme-brand-50' : 'border-theme-outline bg-theme-surface'"
                @press="selectDelivery('express')"
            >
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Express Delivery</text>
                    <text class="text-[12px] text-theme-on-surface-variant">45 minutes &middot; ₦2,000</text>
                </column>
                <icon name="checkmark.circle" :class="$selectedDelivery === 'express' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
            </button>

            <!-- Payment Method -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-3">Payment Method</text>

            <button
                ref="payment-transfer"
                class="w-full h-16 rounded-2xl border items-center justify-between px-4"
                :class="$selectedPayment === 'transfer' ? 'border-theme-primary bg-theme-brand-50' : 'border-theme-outline bg-theme-surface'"
                @press="selectPayment('transfer')"
            >
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Bank Transfer</text>
                    <text class="text-[12px] text-theme-on-surface-variant">Bank App / USSD</text>
                </column>
                <icon name="checkmark.circle" :class="$selectedPayment === 'transfer' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
            </button>

            <button
                ref="payment-card"
                class="w-full h-16 rounded-2xl border mt-3 items-center justify-between px-4"
                :class="$selectedPayment === 'card' ? 'border-theme-primary bg-theme-brand-50' : 'border-theme-outline bg-theme-surface'"
                @press="selectPayment('card')"
            >
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Card Payment</text>
                    <text class="text-[12px] text-theme-on-surface-variant">Debit / Credit Card</text>
                </column>
                <icon name="checkmark.circle" :class="$selectedPayment === 'card' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
            </button>

            <button
                ref="payment-cod"
                class="w-full h-16 rounded-2xl border mt-3 items-center justify-between px-4"
                :class="$selectedPayment === 'cod' ? 'border-theme-primary bg-theme-brand-50' : 'border-theme-outline bg-theme-surface'"
                @press="selectPayment('cod')"
            >
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Cash on Delivery</text>
                    <text class="text-[12px] text-theme-on-surface-variant">Pay when you receive</text>
                </column>
                <icon name="checkmark.circle" :class="$selectedPayment === 'cod' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
            </button>

            <!-- Order Summary -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-2">Order Summary</text>
            <column class="w-full gap-2 p-4 rounded-2xl bg-theme-surface border border-theme-outline">
                <row class="w-full justify-between">
                    <text class="text-[12px] text-theme-on-surface-variant">Subtotal</text>
                    <text class="text-[12px] font-medium text-theme-on-surface">₦{{ number_format(subtotal()) }}</text>
                </row>
                <row class="w-full justify-between">
                    <text class="text-[12px] text-theme-on-surface-variant">Delivery Fee</text>
                    <text class="text-[12px] font-medium text-theme-on-surface">₦{{ number_format(deliveryFee()) }}</text>
                </row>
                <divider class="w-full my-2 border-theme-outline" />
                <row class="w-full justify-between">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Total</text>
                    <text class="text-xl font-bold text-theme-price">₦{{ number_format(total()) }}</text>
                </row>
            </column>

            <text class="text-[11px] text-theme-on-surface-variant text-center mt-4 px-2">
                Secure checkout · Freshness guaranteed
            </text>

        </column>
    </scroll-view>

    <!-- Bottom Place Order button -->
    <column class="safe-area-bottom w-full p-4 bg-theme-surface border-t border-theme-outline">
        <button variant="primary" class="w-full h-16 rounded-xl font-semibold" @press="placeOrder">
            Place Order
        </button>
    </column>

    @include('native.partials.bottom-nav', ['active' => 'cart'])
</column>

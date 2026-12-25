<column ref="product-detail-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="product-scroll" class="w-full">
        <column class="w-full px-4 gap-4">

            <!-- Product Image -->
            <column class="w-full h-56 rounded-xl bg-theme-surface-variant overflow-hidden relative items-center justify-center">
                <image src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover" />
                <button class="absolute top-4 left-4 w-10 h-10 rounded-full bg-black/30 items-center justify-center" @press="goBack">
                    <icon name="chevron.left" class="text-white" :size="20" />
                </button>
                <button class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/30 items-center justify-center" @press="toggleFavourite">
                    <icon name="heart" class="text-white" :size="20" />
                </button>
                <button class="absolute bottom-4 right-4 w-11 h-11 rounded-xl bg-theme-primary items-center justify-center shadow-lg">
                    <icon name="cart" class="text-theme-on-primary" :size="20" />
                </button>
            </column>

            <!-- Category badge -->
            <row class="w-full gap-2">
                <badge variant="success" class="px-2 py-1 rounded-lg">
                    <text class="text-[11px] font-semibold text-theme-on-success">Deep Frozen</text>
                </badge>
                <row class="w-full items-center gap-1">
                    <icon name="star.fill" class="text-theme-rating" :size="14" />
                    <text class="text-[11px] font-medium text-theme-on-surface-variant">{{ $product['rating'] }} ({{ $product['reviews'] }} reviews)</text>
                </row>
            </row>

            <!-- Product name -->
            <text class="text-2xl font-bold text-theme-on-background leading-snug">{{ $product['name'] }}</text>

            <!-- Price -->
            <row class="w-full items-center gap-2 mb-2">
                <text class="text-2xl font-bold text-theme-price">{{ $product['price'] }}</text>
                <text class="text-[12px] text-theme-on-surface-variant">{{ $weight }}</text>
            </row>

            <!-- Stock & delivery -->
            <row class="w-full items-center gap-2 mb-1">
                <icon name="checkmark.circle.fill" class="text-theme-success" :size="16" />
                <text class="text-[12px] font-medium text-theme-success">{{ $product['stock'] }}</text>
            </row>
            <row class="w-full items-center gap-2 mb-6">
                <icon name="clock" class="text-theme-brand" :size="16" />
                <text class="text-[12px] font-medium text-theme-brand">{{ $product['delivery'] }}</text>
            </row>

            <!-- Weight selection -->
            <text class="text-lg font-semibold text-theme-on-background mb-3">Select Weight</text>
            <row class="w-full gap-2 mb-6">
                @foreach ($weights as $weightOption)
                    <button
                        ref="weight-{{ $weightOption }}"
                        class="flex-1 h-11 rounded-xl border items-center justify-center text-[11px] font-medium"
                        :class="$weight === $weightOption ? 'bg-theme-primary border-theme-primary text-theme-on-primary' : 'border-theme-outline bg-theme-surface text-theme-on-surface-variant'"
                        @press="selectWeight('{{ $weightOption }}')"
                    >
                        {{ $weightOption }}
                    </button>
                @endforeach
            </row>

            <!-- Quantity controls -->
            <row class="w-full items-center justify-between mb-6">
                <text class="text-lg font-semibold text-theme-on-background">Quantity</text>
                <row class="items-center gap-2">
                    <button class="w-10 h-10 rounded-lg border border-theme-outline items-center justify-center" @press="decrementQuantity">
                        <icon name="minus" class="text-theme-on-surface-variant" :size="16" />
                    </button>
                    <text class="text-lg font-semibold text-theme-on-surface">{{ $quantity }}</text>
                    <button class="w-10 h-10 rounded-lg border border-theme-outline items-center justify-center" @press="incrementQuantity">
                        <icon name="plus" class="text-theme-on-surface-variant" :size="16" />
                    </button>
                </row>
            </row>

            <!-- Guarantee sections -->
            <row class="w-full gap-3 mb-6">
                <column class="flex-1 items-center gap-1 p-2.5 rounded-xl bg-theme-surface border border-theme-outline">
                    <icon name="thermometer.snowflake" class="text-theme-brand" :size="20" />
                    <text class="text-[11px] font-medium text-theme-on-background">Deep Frozen</text>
                    <text class="text-[10px] text-theme-on-surface-variant text-center">Guarantee</text>
                </column>
                <column class="flex-1 items-center gap-1 p-2.5 rounded-xl bg-theme-surface border border-theme-outline">
                    <icon name="bolt.fill" class="text-theme-brand" :size="20" />
                    <text class="text-[11px] font-medium text-theme-on-background">Fast Delivery</text>
                    <text class="text-[10px] text-theme-on-surface-variant text-center">Same-day</text>
                </column>
                <column class="flex-1 items-center gap-1 p-2.5 rounded-xl bg-theme-surface border border-theme-outline">
                    <icon name="checkmark.seal.fill" class="text-theme-success" :size="20" />
                    <text class="text-[11px] font-medium text-theme-on-background">Quality Checked</text>
                    <text class="text-[10px] text-theme-on-surface-variant text-center">Verified</text>
                </column>
            </row>

            <!-- Description -->
            <text class="text-lg font-semibold text-theme-on-background mb-2">Product Description</text>
            <text class="text-[14px] text-theme-on-surface-variant leading-relaxed">{{ $product['description'] }}</text>

            <!-- Related products -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-3">Related Products</text>
            <scroll-view ref="related-scroll" horizontal class="w-full h-56 gap-3 px-0">
                <row class="gap-3">
                    @foreach ($relatedProducts as $related)
                        @include('native.partials.product-card', [
                            'product' => $related,
                        ])
                    @endforeach
                </row>
            </scroll-view>

        </column>
    </scroll-view>

    <!-- Bottom purchase area -->
    <column class="safe-area-bottom w-full p-4 bg-theme-surface border-t border-theme-outline">
        <row class="w-full items-center justify-between mb-3">
            <button class="w-11 h-11 rounded-xl border border-theme-outline items-center justify-center" @press="navigate('/cart')">
                <icon name="cart" class="text-theme-brand" :size="20" />
            </button>
            <column class="text-right">
                <text class="text-[12px] font-medium text-theme-on-surface-variant">Total</text>
                <text class="text-[20px] font-bold text-theme-price">
                    {{ $this->total() }}
                </text>
            </column>
        </row>
        <button variant="primary" class="w-full h-12 rounded-xl font-semibold" @press="addToCart">
            Add to Cart
        </button>
    </column>

    @include('native.partials.bottom-nav', ['active' => 'shop'])
</column>

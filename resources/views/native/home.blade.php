<column ref="home-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="home-scroll" class="w-full">
        <column class="w-full px-4 py-4 gap-6">

            <!-- Header -->
            <row class="w-full items-start justify-between mb-2">
                <column class="gap-1">
                    <image src="images/nativephp-logo.png" alt="FRESH FREEZE" class="w-10 h-10 object-contain" />
                    <text class="text-[12px] font-medium text-theme-on-background">Ibadan, Nigeria</text>
                </column>
                <row class="items-center gap-3">
                    <icon name="bell" class="text-theme-on-background" :size="22" a11y-label="Notifications" a11y-hint="Shows your notification center" @press="showNotifications" />
                    <image src="images/nativephp-logo.png" alt="Customer profile" class="w-9 h-9 rounded-full object-cover border border-theme-outline" />
                </row>
            </row>

            <!-- Search bar -->
            <row class="w-full items-center gap-2 mb-2">
                <outlined-text-input label="Search products" native:model="searchQuery" class="flex-1" />
                <button variant="primary" class="px-3 py-3 rounded-xl" @press="goToShop">
                    <icon name="slider.horizontal.3" class="text-theme-on-primary" :size="18" />
                </button>
            </row>

            <!-- Promotional banner -->
            <column class="w-full rounded-2xl bg-theme-primary p-6 gap-3" @press="goToShop">
                <row class="w-full items-start justify-between">
                    <column class="gap-1">
                        <text class="text-[12px] font-medium text-theme-on-primary opacity-90">Frozen Party Essentials</text>
                        <text class="text-2xl font-bold text-theme-on-primary leading-tight">Owambe Pack</text>
                        <text class="text-lg font-bold text-theme-on-primary">₦145,000</text>
                        <badge variant="success" class="px-2 py-1 rounded-lg">
                            <text class="text-[10px] font-semibold text-theme-on-success">Save ₦15,000</text>
                        </badge>
                    </column>
                    <image src="images/nativephp-logo.png" alt="Promo" class="w-20 h-20 object-contain opacity-15" />
                </row>
                <row class="w-full justify-end mt-2">
                    <button variant="primary" class="px-5 py-2 rounded-xl" @press="goToShop">
                        <text class="text-theme-on-primary font-semibold">Shop Now</text>
                    </button>
                </row>
            </column>

            <!-- Categories -->
            <text class="text-lg font-semibold text-theme-on-background">Categories</text>
            <row class="w-full gap-3 mb-6">
                @foreach ($categories as $category)
                    <column
                        ref="cat-{{ $category['id'] }}"
                        class="items-center gap-2"
                        @press="selectCategory('{{ $category['id'] }}')"
                        :class="$selectedCategory === $category['id'] ? '' : ''"
                    >
                        <column class="w-12 h-12 rounded-xl bg-theme-surface-variant items-center justify-center border" :class="$selectedCategory === $category['id'] ? 'border-theme-primary' : 'border-theme-outline'">
                            <icon name="{{ $category['icon'] }}" :class="$selectedCategory === $category['id'] ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="20" />
                        </column>
                        <text class="text-[11px] font-medium" :class="$selectedCategory === $category['id'] ? 'text-theme-primary' : 'text-theme-on-surface-variant'">{{ $category['name'] }}</text>
                    </column>
                @endforeach
            </row>

            <!-- Popular Near You -->
            <row class="w-full justify-between mb-3">
                <text class="text-lg font-semibold text-theme-on-background">Popular Near You</text>
                <text class="text-[12px] font-medium text-theme-brand" @press="goToShop">View All →</text>
            </row>

            <!-- Product grid -->
            <column class="w-full gap-3">
                @foreach (array_chunk($products, 2) as $rowProducts)
                    <row class="w-full gap-3">
                        @foreach ($rowProducts as $product)
                            @include('native.partials.product-card', ['product' => $product])
                        @endforeach
                    </row>
                @endforeach
            </column>

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'home'])
</column>

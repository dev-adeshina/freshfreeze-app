<column ref="shop-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="shop-scroll" class="w-full">
        <column class="w-full px-4 py-4 gap-4">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[24px] font-bold text-theme-on-background">Shop</text>
                <button class="w-10 h-10 items-center justify-center" @press="navigate('/cart')">
                    <icon name="cart" class="text-theme-on-background" :size="22" />
                </button>
            </row>

            <!-- Search bar -->
            <row class="w-full items-center gap-2 mb-3">
                <outlined-text-input placeholder="Search products" native:model="searchQuery" class="flex-1" />
            </row>

            <!-- Category filter chips -->
            <text class="text-[12px] font-medium text-theme-on-surface-variant mb-2">Categories</text>
            <row class="w-full gap-2 mb-4">
                @foreach ($categories as $category)
                    <button
                        ref="cat-{{ $category['id'] }}"
                        class="px-3 py-2 rounded-lg border text-[11px] font-medium"
                        :class="$selectedCategory === $category['id'] ? 'bg-theme-primary border-theme-primary text-theme-on-primary' : 'border-theme-outline bg-theme-surface text-theme-on-surface-variant'"
                        @press="selectCategory('{{ $category['id'] }}')"
                    >
                        {{ $category['name'] }}
                    </button>
                @endforeach
            </row>

            <!-- Product grid header with sort -->
            <row class="w-full justify-between items-center mb-3">
                <text class="text-lg font-semibold text-theme-on-background">Products</text>
                <select native:model="sortBy" :options="['Featured', 'Price: Low to High', 'Price: High to Low']" a11y-label="Sort products" class="w-36" />
            </row>

            <!-- Product grid -->
            <column class="w-full gap-3">
                @foreach (array_chunk($products, 2) as $rowProducts)
                    <row class="w-full gap-3">
                        @foreach ($rowProducts as $product)
                            @include('native.partials.product-card', [
                                'product' => $product,
                                'onAdd' => 'addToCart',
                                'onFavourite' => 'toggleFavourite',
                            ])
                        @endforeach
                    </row>
                @endforeach
            </column>

            @if (count($products) === 0)
                <column class="w-full items-center py-12 text-center">
                    <icon name="magnifyingglass" class="text-theme-on-surface-variant opacity-30" :size="40" />
                    <text class="text-[14px] text-theme-on-surface-variant mt-3">No products found</text>
                </column>
            @endif

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'shop'])
</column>

<column ref="shop-screen" fill class="safe-area-top bg-theme-background">
    <scroll-view ref="shop-scroll" class="w-full flex-1">
        <column class="w-full px-4 py-4 gap-3">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[21px] font-bold text-theme-on-background">Shop</text>
                <pressable class="w-10 h-10 items-center justify-center" @press="navigate('/cart')" a11y-label="Open cart">
                    <icon name="cart" class="text-theme-on-background" :size="22" />
                </pressable>
            </row>

            <!-- Search bar -->
            <row class="w-full items-center gap-2 mb-3">
                <outlined-text-input placeholder="Search products" native:model="searchQuery" class="flex-1 h-11 text-[13px] rounded-lg" />
            </row>

            <!-- Category filter chips -->
            <text class="text-[10px] font-medium text-theme-on-surface-variant mb-2">Categories</text>
            <row class="w-full gap-2 mb-2">
                @foreach ($categories as $category)
                    <pressable
                        ref="cat-{{ $category['id'] }}"
                        class="px-3 py-2 rounded-lg border text-[11px] font-medium items-center justify-center"
                        :class="$selectedCategory === $category['id'] ? 'bg-theme-primary border-theme-primary text-theme-on-primary' : 'border-theme-outline bg-theme-surface text-theme-on-surface-variant'"
                        @press="selectCategory('{{ $category['id'] }}')"
                        a11y-label="Filter by {{ $category['name'] }}"
                    >
                        {{ $category['name'] }}
                    </pressable>
                @endforeach
            </row>

            <!-- Product grid header with sort -->
            <row class="w-full justify-between items-center mb-2">
                <text class="text-[18px] font-semibold text-theme-on-background">Products</text>
                <select native:model="sortBy" :options="['Featured', 'Price: Low to High', 'Price: High to Low']" a11y-label="Sort products" class="w-36 h-10 rounded-lg border border-theme-outline" />
            </row>

            <!-- Product grid -->
            <lazy-grid :columns="2" :gap="12" class="w-full">
                @foreach ($products as $product)
                    @include('native.partials.product-card', ['product' => $product])
                @endforeach
            </lazy-grid>

            @if (count($products) === 0)
                <column class="w-full items-center py-12 text-center">
                    <icon name="magnifyingglass" class="text-theme-on-surface-variant opacity-30" :size="40" />
                    <text class="text-[14px] text-theme-on-surface-variant mt-3">No products found</text>
                </column>
            @endif

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'shop', 'cartCount' => 2])
</column>

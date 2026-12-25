<column ref="product-card" class="w-1/2" @navigate='/product-detail'>
    <column class="w-full gap-2">
        <column ref="product-image" class="w-full h-40 rounded-xl bg-theme-surface-variant overflow-hidden items-center justify-center relative">
            <image src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover" />
            @if (! empty($product['badge']))
                <column class="absolute top-2 left-2">
                    <badge variant="success" class="px-2 py-1 rounded-lg">
                        <text class="text-[10px] font-semibold text-theme-on-success">{{ $product['badge'] }}</text>
                    </badge>
                </column>
            @endif
            <button class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/90 items-center justify-center shadow-sm" @press="toggleFavourite({{ $product['id'] }})">
                <icon name="heart" class="text-theme-danger" :size="18" />
            </button>
        </column>
        <text class="text-base font-semibold text-theme-on-surface line-clamp-1">{{ $product['name'] }}</text>
        <text class="text-sm text-theme-on-surface-variant">{{ $product['weight'] }} &middot; {{ $product['category'] }}</text>
        <row class="w-full items-center justify-between mt-1">
            <text class="text-base font-bold text-theme-price">{{ $product['price'] }}</text>
            <button class="w-8 h-8 rounded-full bg-theme-primary items-center justify-center" @press="addToCart({{ $product['id'] }})">
                <icon name="plus" class="text-theme-on-primary" :size="16" />
            </button>
        </row>
    </column>
</column>

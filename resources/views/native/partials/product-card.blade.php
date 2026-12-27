@use('App\Icons\Ios')
@use('App\Icons\Android')

@props(['product', 'width' => 'w-full'])

<column class="{{ $width }} gap-1.5 p-2 rounded-[13px] bg-white border border-[#e4ebf3] overflow-hidden">
    <column class="w-full h-[112px] rounded-[9px] bg-[#edf2f7] overflow-hidden relative items-center justify-center">
        <image src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover" />
        @if (isset($product['badge']) && $product['badge'])
            <column class="absolute bottom-1.5 left-1.5 px-1.5 py-1 rounded-[6px] bg-white">
                <text class="text-[8px] font-extrabold text-[#0877df]">{{ $product['badge'] }}</text>
            </column>
        @endif
        <pressable class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-white/95 items-center justify-center" @press="toggleFavourite({{ $product['id'] }})" a11y-label="Favourite">
            <icon name="heart" class="text-[#52647a]" :size="14" />
        </pressable>
    </column>
    <column class="px-0.5 py-1 gap-0.5">
        <text class="text-[12px] font-extrabold text-[#172b4d] leading-[1.2] truncate">{{ $product['name'] }}</text>
        <text class="text-[9px] text-[#718096] mt-1">{{ $product['meta'] ?? '' }}</text>
        <row class="w-full items-center justify-between gap-1.5 mt-2">
            <column class="gap-0">
                <text class="text-[12px] font-extrabold text-[#075fc6] leading-none whitespace-nowrap">{{ $product['price'] }}</text>
                @if (isset($product['unit']) && $product['unit'])
                    <text class="text-[9px] text-[#718096] font-medium">{{ $product['unit'] }}</text>
                @endif
            </column>
            <pressable class="w-7 h-7 rounded-full bg-[#0877df] items-center justify-center" @press="addToCart({{ $product['id'] }})" a11y-label="Add to cart">
                <icon name="plus" class="text-white" :size="15" />
            </pressable>
        </row>
    </column>
</column>
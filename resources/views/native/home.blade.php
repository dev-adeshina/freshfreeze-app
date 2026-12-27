<column ref="home-screen" fill class="safe-area-top bg-theme-background">
    <scroll-view ref="home-scroll" class="w-full flex-1">
        <column class="w-full px-4 py-3 gap-3">

            <!-- Header -->
            <row class="w-full items-center justify-between">
                <column class="gap-0.5">
                    <row class="items-center gap-2">
                        <column class="w-9 h-9 rounded-[11px] bg-white border border-[#dbeaf8] items-center justify-center">
                            <text class="text-[18px] font-extrabold text-[#075fc6] leading-none">F</text>
                        </column>
                        <column class="gap-0">
                            <text class="text-[18px] font-extrabold tracking-[-0.65px] text-[#075fc6] leading-none">FRESH FREEZE</text>
                            <text class="text-[8px] tracking-[1px] text-[#8190a3] font-bold leading-none mt-1">FROZEN FOODS • FRESH QUALITY</text>
                        </column>
                    </row>
                </column>
                <row class="items-center gap-2.5">
                    <pressable class="w-9 h-9 rounded-[11px] items-center justify-center" @press="showNotifications" a11y-label="Notifications">
                        <icon name="bell" class="text-theme-on-surface" :size="19" />
                    </pressable>
                    <pressable class="w-8 h-8 rounded-full bg-[#d9ebff] items-center justify-center border-2 border-white" @press="editProfile" a11y-label="Account">
                        <text class="text-[12px] font-extrabold text-[#075fc6]">A</text>
                    </pressable>
                </row>
            </row>

            <!-- Delivery location -->
            <row class="items-center gap-1.5 mt-2">
                <icon name="location.fill" class="text-[#0877df]" :size="15" />
                <column class="gap-0">
                    <text class="text-[10px] text-[#718096] font-medium">Deliver to</text>
                    <text class="text-[12px] font-bold text-[#172b4d]">Ibadan, Oyo ⌄</text>
                </column>
            </row>

            <!-- Search bar -->
            <row class="w-full items-center gap-2 mt-3">
                <row class="flex-1 h-10 items-center gap-2 border border-[#e4ebf3] bg-white rounded-[11px] px-3">
                    <icon name="magnifyingglass" class="text-[#7d91a8]" :size="17" />
                    <outlined-text-input placeholder="Search beef, chicken, fish..." native:model="searchQuery" class="flex-1 h-10 text-[10px] rounded-[11px] px-0 m-0" />
                </row>
                <pressable class="w-10 h-10 rounded-[11px] bg-[#0877df] items-center justify-center" @press="goToShop" a11y-label="Filters">
                    <icon name="slider.horizontal.3" class="text-white" :size="18" />
                </pressable>
            </row>

            <!-- Promotional banner -->
            <row class="w-full h-[151px] rounded-[15px] bg-[#0877df] overflow-hidden relative">
                <column class="flex-1 p-4 gap-1 justify-center">
                    <text class="text-[9px] tracking-[0.8px] uppercase font-extrabold text-white opacity-85">Frozen Party Essentials</text>
                    <text class="text-[21px] font-extrabold text-white leading-[1.08] tracking-[-0.5px]">Owambe Pack</text>
                    <text class="text-[17px] font-extrabold text-white">₦145,000</text>
                    <text class="text-[9px] text-white opacity-88 mt-1">Beef • Chicken • Turkey • Fish & more</text>
                    <row class="mt-2">
                        <pressable class="h-[29px] rounded-[8px] px-3 bg-white items-center justify-center" @press="goToShop">
                            <text class="text-[10px] font-extrabold text-[#075fc6]">Shop Now</text>
                        </pressable>
                    </row>
                </column>
                <image src="images/banners/owambe-pack.jpg" alt="Owambe Pack" class="w-[120px] h-[151px]" fit="cover" />
                <column class="absolute top-3 right-2.5 px-2 py-1.5 rounded-[8px] bg-white items-center justify-center">
                    <text class="text-[9px] font-extrabold text-[#075fc6]">Save ₦15,000</text>
                </column>
            </row>

            <!-- Categories -->
            <column class="mt-4 gap-2">
                <row class="w-full items-center justify-between min-h-5">
                    <text class="text-[16px] font-extrabold text-[#172b4d]">Shop by Category</text>
                    <pressable class="px-2 py-1" @press="goToShop">
                        <text class="text-[10px] font-bold text-[#075fc6]">View All →</text>
                    </pressable>
                </row>
                <row class="w-full gap-2">
                    @foreach ($categories as $category)
                        <column
                            ref="cat-{{ $category['id'] }}"
                            class="flex-1 items-center gap-1.5 border border-[#e4ebf3] bg-white rounded-[11px] py-2 px-1"
                            @press="selectCategory('{{ $category['id'] }}')"
                        >
                            <column class="w-8 h-7 rounded-[9px] bg-[#eff7ff] items-center justify-center">
                                <icon :ios="$category['iconIos']" :android="$category['iconAndroid']" :class="$selectedCategory === $category['id'] ? 'text-white' : 'text-[#1679d8]'" :size="19" />
                            </column>
                            <text class="text-[10px] font-semibold text-[#50627a] leading-none">{{ $category['name'] }}</text>
                        </column>
                    @endforeach
                </row>
            </column>

            <!-- Popular Near You -->
            <column class="mt-4 gap-2">
                <row class="w-full items-center justify-between min-h-5">
                    <text class="text-[16px] font-extrabold text-[#172b4d]">Popular Near You</text>
                    <pressable class="px-2 py-1" @press="goToShop">
                        <text class="text-[10px] font-bold text-[#075fc6]">View All →</text>
                    </pressable>
                </row>
                <lazy-grid :columns="2" :gap="10" class="w-full">
                    @foreach ($products as $product)
                        @include('native.partials.product-card', ['product' => $product])
                    @endforeach
                </lazy-grid>
            </column>

            <!-- Assurance -->
            <row class="w-full gap-1.5 mt-4 p-2.5 border border-[#e4ebf3] bg-white rounded-[11px]">
                <column class="flex-1 items-center gap-1">
                    <icon name="snowflake" class="text-[#0877df]" :size="17" />
                    <text class="text-[8px] font-bold text-[#53677f] text-center leading-[1.15]">Frozen Guaranteed</text>
                </column>
                <column class="flex-1 items-center gap-1">
                    <icon name="truck" class="text-[#0877df]" :size="17" />
                    <text class="text-[8px] font-bold text-[#53677f] text-center leading-[1.15]">Fast Delivery in Ibadan</text>
                </column>
                <column class="flex-1 items-center gap-1">
                    <icon name="checkmark.seal" class="text-[#0877df]" :size="17" />
                    <text class="text-[8px] font-bold text-[#53677f] text-center leading-[1.15]">Quality Assured</text>
                </column>
            </row>

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'home', 'cartCount' => 2])
</column>
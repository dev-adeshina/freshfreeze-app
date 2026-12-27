@use('App\Icons\Ios')
@use('App\Icons\Android')

<row ref="bottom-nav" class="safe-area-bottom min-h-[65px] bg-white border-t border-[#e5ebf2] px-3 py-2 items-center justify-between">
    <column ref="nav-home" class="items-center gap-1" @navigate='/'>
        <icon :ios="Ios::House" :android="Android::Home" :class="$active === 'home' ? 'text-[#0877df]' : 'text-[#8592a2]'" :size="18" />
    </column>
    <column ref="nav-shop" class="items-center gap-1" @navigate='/shop'>
        <icon :ios="Ios::Magnifyingglass" :android="Android::Search" :class="$active === 'shop' ? 'text-[#0877df]' : 'text-[#8592a2]'" :size="18" />
    </column>
    <column ref="nav-cart" class="items-center gap-1 relative" @navigate='/cart'>
        <icon :ios="Ios::Cart" :android="Android::ShoppingCart" :class="$active === 'cart' ? 'text-[#0877df]' : 'text-[#8592a2]'" :size="18" />
        @if (($cartCount ?? 0) > 0)
            <column class="absolute -top-1 -right-2 min-w-[14px] h-[14px] px-0.5 rounded-[10px] bg-[#e34b52] items-center justify-center border-1.5 border-white">
                <text class="text-[8px] font-bold text-white">{{ $cartCount ?? 0 }}</text>
            </column>
        @endif
    </column>
    <column ref="nav-orders" class="items-center gap-1" @navigate='/orders'>
        <icon :ios="Ios::ListBullet" :android="Android::List" :class="$active === 'orders' ? 'text-[#0877df]' : 'text-[#8592a2]'" :size="18" />
    </column>
    <column ref="nav-account" class="items-center gap-1" @navigate='/account'>
        <icon :ios="Ios::Person" :android="Android::Person" :class="$active === 'account' ? 'text-[#0877df]' : 'text-[#8592a2]'" :size="18" />
    </column>
</row>

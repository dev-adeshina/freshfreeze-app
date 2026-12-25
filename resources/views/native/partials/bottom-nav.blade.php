<row ref="bottom-nav" class="safe-area-bottom h-16 bg-theme-surface border-t border-theme-outline px-4 items-center justify-between">
    <column ref="nav-home" class="items-center gap-1" @navigate='/' :class="$active === 'home' ? '' : ''">
        <icon name="house" :class="$active === 'home' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="24" />
        <text class="text-[11px] font-medium" :class="$active === 'home' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Home</text>
    </column>
    <column ref="nav-shop" class="items-center gap-1" @navigate='/shop'>
        <icon name="magnifyingglass" :class="$active === 'shop' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="24" />
        <text class="text-[11px] font-medium" :class="$active === 'shop' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Shop</text>
    </column>
    <column ref="nav-cart" class="items-center gap-1" @navigate='/cart'>
        <icon name="cart" :class="$active === 'cart' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="24" />
        <text class="text-[11px] font-medium" :class="$active === 'cart' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Cart</text>
    </column>
    <column ref="nav-orders" class="items-center gap-1" @navigate='/orders'>
        <icon name="list.bullet" :class="$active === 'orders' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="24" />
        <text class="text-[11px] font-medium" :class="$active === 'orders' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Orders</text>
    </column>
    <column ref="nav-account" class="items-center gap-1" @navigate='/account'>
        <icon name="person.crop.circle" :class="$active === 'account' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="24" />
        <text class="text-[11px] font-medium" :class="$active === 'account' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Account</text>
    </column>
</row>

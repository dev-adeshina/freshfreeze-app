@use('App\Icons\Ios')
@use('App\Icons\Android')

<row ref="bottom-nav" class="safe-area-bottom h-12 bg-theme-surface border-t border-theme-outline px-4 items-center justify-between">
    <column ref="nav-home" class="items-center gap-1" @navigate='/' :class="$active === 'home' ? '' : ''">
        <icon :ios="Ios::House" :android="Android::Home" :class="$active === 'home' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="22" />
        <text class="text-[11px] font-medium" :class="$active === 'home' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Home</text>
    </column>
    <column ref="nav-shop" class="items-center gap-1" @navigate='/shop'>
        <icon :ios="Ios::Magnifyingglass" :android="Android::Search" :class="$active === 'shop' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="22" />
        <text class="text-[11px] font-medium" :class="$active === 'shop' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Shop</text>
    </column>
    <column ref="nav-cart" class="items-center gap-1" @navigate='/cart'>
        <icon :ios="Ios::Cart" :android="Android::ShoppingCart" :class="$active === 'cart' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="22" />
        <text class="text-[11px] font-medium" :class="$active === 'cart' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Cart</text>
    </column>
    <column ref="nav-orders" class="items-center gap-1" @navigate='/orders'>
        <icon :ios="Ios::ListBullet" :android="Android::List" :class="$active === 'orders' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="22" />
        <text class="text-[11px] font-medium" :class="$active === 'orders' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Orders</text>
    </column>
    <column ref="nav-account" class="items-center gap-1" @navigate='/account'>
        <icon :ios="Ios::Person" :android="Android::Person" :class="$active === 'account' ? 'text-theme-primary' : 'text-theme-on-surface-variant'" :size="22" />
        <text class="text-[11px] font-medium" :class="$active === 'account' ? 'text-theme-primary' : 'text-theme-on-surface-variant'">Account</text>
    </column>
</row>

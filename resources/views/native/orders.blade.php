<column ref="orders-screen" fill class="safe-area-top bg-theme-background">
    <scroll-view ref="orders-scroll" class="w-full flex-1">
        <column class="w-full px-4 py-4 gap-4">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[21px] font-bold text-theme-on-background">My Orders</text>
            </row>

            <!-- Tabs -->
            <row class="w-full gap-1 mb-4">
                <pressable
                    ref="tab-active"
                    class="flex-1 h-11 rounded-xl border items-center justify-center text-[11px] font-medium"
                    :class="$activeTab === 'active' ? 'border-theme-primary bg-theme-brand-50 text-theme-primary' : 'border-theme-outline bg-theme-surface text-theme-on-surface-variant'"
                    @press="selectTab('active')"
                >
                    Active Orders
                </pressable>
                <pressable
                    ref="tab-past"
                    class="flex-1 h-11 rounded-xl border items-center justify-center text-[11px] font-medium"
                    :class="$activeTab === 'past' ? 'border-theme-primary bg-theme-brand-50 text-theme-primary' : 'border-theme-outline bg-theme-surface text-theme-on-surface-variant'"
                    @press="selectTab('past')"
                >
                    Past Orders
                </pressable>
            </row>

            @if ($activeTab === 'active')
                @if (count($activeOrders) > 0)
                    @foreach ($activeOrders as $order)
                        <column class="w-full gap-2 mb-3">
                            <row class="w-full items-start justify-between gap-2 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                                <column class="gap-0.5">
                                    <row class="w-full items-center justify-between">
                                        <text class="text-[14px] font-semibold text-theme-on-surface">{{ $order['id'] }}</text>
                                        <badge variant="success" class="px-2 py-1 rounded-lg">
                                            <text class="text-[12px] font-semibold text-theme-on-success">{{ $order['status'] }}</text>
                                        </badge>
                                    </row>
                                    <text class="text-[12px] text-theme-on-surface-variant">{{ $order['date'] }}</text>
                                    <text class="text-[12px] text-theme-on-surface-variant">{{ $order['items'] }}</text>
                                </column>
                                <text class="text-[14px] font-bold text-theme-price whitespace-nowrap">{{ $order['total'] }}</text>
                            </row>
                            <row class="w-full justify-between items-center">
                                <pressable class="flex-1 h-10 rounded-lg border border-theme-outline items-center justify-center text-[12px]" @press="viewDetails('{{ $order['id'] }}')">
                                    View Details
                                </pressable>
                                <pressable class="flex-1 h-10 rounded-lg border border-theme-outline items-center justify-center text-[12px] text-theme-brand" @press="trackOrder('{{ $order['id'] }}')">
                                    Track Order
                                </pressable>
                            </row>
                        </column>
                    @endforeach
                @else
                    <column class="w-full items-center py-12 text-center">
                        <icon name="clock" class="text-theme-on-surface-variant opacity-30" :size="48" />
                        <text class="text-[18px] font-semibold text-theme-on-background mt-3">No active orders</text>
                        <text class="text-[14px] text-theme-on-surface-variant mt-1">Your active orders will appear here.</text>
                    </column>
                @endif
            @else
                @if (count($pastOrders) > 0)
                    @foreach ($pastOrders as $order)
                        <column class="w-full gap-2 mb-3">
                            <row class="w-full items-start justify-between gap-2 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                                <column class="gap-0.5">
                                    <row class="w-full items-center justify-between">
                                        <text class="text-[14px] font-semibold text-theme-on-surface">{{ $order['id'] }}</text>
                                        <badge variant="success" class="px-2 py-1 rounded-lg">
                                            <text class="text-[12px] font-semibold text-theme-on-success">{{ $order['status'] }}</text>
                                        </badge>
                                    </row>
                                    <text class="text-[12px] text-theme-on-surface-variant">{{ $order['date'] }}</text>
                                    <text class="text-[12px] text-theme-on-surface-variant">{{ $order['items'] }}</text>
                                </column>
                                <text class="text-[14px] font-bold text-theme-price whitespace-nowrap">{{ $order['total'] }}</text>
                            </row>
                            <row class="w-full justify-between items-center">
                                <pressable class="flex-1 h-10 rounded-lg border border-theme-outline items-center justify-center text-[12px]" @press="viewDetails('{{ $order['id'] }}')">
                                    View Details
                                </pressable>
                                <pressable class="flex-1 h-10 rounded-lg border border-theme-outline items-center justify-center text-[12px] text-theme-brand" @press="trackOrder('{{ $order['id'] }}')">
                                    Track Order
                                </pressable>
                            </row>
                        </column>
                    @endforeach
                @else
                    <column class="w-full items-center py-12 text-center">
                        <icon name="clock" class="text-theme-on-surface-variant opacity-30" :size="48" />
                        <text class="text-[18px] font-semibold text-theme-on-background mt-3">No past orders</text>
                        <text class="text-[14px] text-theme-on-surface-variant mt-1">Your order history will appear here.</text>
                    </column>
                @endif
            @endif

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'orders', 'cartCount' => 2])
</column>

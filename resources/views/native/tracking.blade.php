<column ref="tracking-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="tracking-scroll" class="w-full">
        <column class="w-full px-4 py-4 gap-5">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <button class="w-10 h-10 rounded-lg border border-theme-outline items-center justify-center" @press="goBack">
                    <icon name="chevron.left" class="text-theme-on-surface-variant" :size="20" />
                </button>
                <text class="text-xl font-bold text-theme-on-background">Order Tracking</text>
                <button class="w-10 h-10 rounded-lg border border-theme-outline items-center justify-center" @press="contactSupport">
                    <icon name="headset" class="text-theme-on-surface-variant" :size="20" />
                </button>
            </row>

            <!-- Order Information -->
            <row class="w-full items-start justify-between gap-3 p-4 rounded-2xl bg-theme-surface border border-theme-outline mb-5">
                <column class="gap-1">
                    <text class="text-[12px] font-medium text-theme-on-surface-variant">Order Number</text>
                    <text class="text-lg font-semibold text-theme-on-surface">{{ $orderNumber }}</text>
                    <text class="text-[11px] font-medium text-theme-brand">Live Tracking</text>
                </column>
                <text class="text-[14px] font-bold text-theme-price">{{ $estimatedDelivery }}</text>
            </row>

            <!-- Map Section -->
            <text class="text-lg font-semibold text-theme-on-background mb-3">Delivery Map</text>
            <column class="w-full h-80 rounded-2xl bg-theme-surface-variant border border-theme-outline overflow-hidden relative items-center justify-center">
                <image src="images/nativephp-logo.png" alt="Delivery Map" class="w-full h-full object-cover opacity-30" />
                <column class="absolute inset-0 flex-col items-center justify-center gap-2">
                    <icon name="map" class="text-theme-brand opacity-60" :size="40" />
                    <text class="text-[12px] font-medium text-theme-on-surface-variant">Delivery Route</text>
                    <text class="text-[11px] text-theme-on-surface-variant opacity-60">Static map preview</text>
                </column>
                <button class="absolute top-3 right-3 w-10 h-10 rounded-lg border border-theme-outline bg-white/90 items-center justify-center text-[11px]" @press="viewFullMap">
                    Full Map
                </button>
            </column>
            <row class="w-full justify-between mt-2">
                <text class="text-[12px] text-theme-on-surface-variant">Rider: {{ $rider['distance'] }}</text>
                <text class="text-[11px] font-medium text-theme-brand">Customer Destination</text>
            </row>

            <!-- Order Status -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-3">Order Status</text>
            <column class="w-full gap-1">
                @foreach ($statusTimeline as $index => $status)
                    <row class="w-full items-center gap-3 py-2" @if ($index < count($statusTimeline) - 1) border-b border-theme-outline @endif>
                        <!-- Status indicator -->
                        <column class="w-2 h-2 rounded-full" :class="$status['completed'] ? 'bg-theme-primary' : 'bg-theme-outline'">
                            @if ($status['active'] && ! $status['completed'])
                                <text class="text-[6px] font-bold text-theme-on-primary leading-none">!</text>
                            @endif
                        </column>
                        <!-- Connector line -->
                        @if ($index > 0)
                            <column class="w-0.5 h-3 -mt-2" :class="$statusTimeline[$index - 1]['completed'] ? 'bg-theme-primary' : 'bg-theme-outline'" />
                        @endif
                        <!-- Status label -->
                        <text class="text-[12px] font-medium" :class="$status['completed'] || $status['active'] ? 'text-theme-on-surface' : 'text-theme-on-surface-variant'">
                            {{ $status['label'] }}
                        </text>
                    </row>
                @endforeach
            </column>

            <!-- Rider Information -->
            <text class="text-lg font-semibold text-theme-on-background mt-6 mb-3">Your Rider</text>
            <row class="w-full items-start justify-between gap-3 p-4 rounded-2xl bg-theme-surface border border-theme-outline mb-5">
                <image src="{{ $rider['image'] }}" alt="{{ $rider['name'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-theme-outline" />
                <column class="flex-1 gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">{{ $rider['name'] }}</text>
                    <row class="w-full items-center gap-1">
                        <icon name="star.fill" class="text-theme-warning text-[12px]" />
                        <text class="text-[12px] font-medium text-theme-on-surface">{{ $rider['rating'] }}</text>
                        <text class="text-[11px] text-theme-on-surface-variant">({{ $rider['reviews'] }} reviews)</text>
                    </row>
                    <text class="text-[12px] text-theme-on-surface-variant">{{ $rider['distance'] }}</text>
                </column>
                <column class="gap-2">
                    <button class="w-10 h-10 rounded-full border border-theme-outline items-center justify-center" @press="callRider">
                        <icon name="phone" class="text-theme-brand" :size="18" />
                    </button>
                    <button class="w-10 h-10 rounded-full border border-theme-outline items-center justify-center" @press="chatRider">
                        <icon name="message" class="text-theme-brand" :size="18" />
                    </button>
                </column>
            </row>

            <!-- Live Weighing Photo Proof -->
            <text class="text-lg font-semibold text-theme-on-background mb-3">Live Weighing Photo Proof</text>
            <row class="w-full items-start justify-between mb-2">
                <text class="text-[11px] font-semibold text-theme-on-surface-variant">Verified</text>
                <badge variant="success" class="px-2 py-1 rounded-lg">
                    <text class="text-[10px] font-semibold text-theme-on-success">Quality Verified</text>
                </badge>
            </row>
            <row class="w-full gap-2">
                @foreach ($weighingPhotos as $photo)
                    <column class="w-1/3 gap-1">
                        <image src="{{ $photo['url'] }}" alt="{{ $photo['label'] }}" class="w-full h-32 rounded-xl object-cover" />
                        <text class="text-[11px] font-medium text-theme-on-surface">{{ $photo['label'] }}</text>
                        <text class="text-[10px] text-theme-on-surface-variant">{{ $photo['time'] }}</text>
                        <badge variant="success" class="px-1 py-0.5 rounded-lg">
                            <text class="text-[8px] font-semibold text-theme-on-success">✓ Verified</text>
                        </badge>
                    </column>
                @endforeach
            </row>

        </column>
    </scroll-view>

    <!-- Bottom Call Rider button -->
    <column class="safe-area-bottom w-full p-4 bg-theme-surface border-t border-theme-outline">
        <button variant="primary" class="w-full h-16 rounded-xl font-semibold" @press="callRider">
            Call Rider
        </button>
    </column>

    @include('native.partials.bottom-nav', ['active' => 'orders'])
</column>

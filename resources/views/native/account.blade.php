<column ref="account-screen" fill class="safe-area bg-theme-background">
    <scroll-view ref="account-scroll" class="w-full">
        <column class="w-full px-4 py-4 gap-6">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[28px] font-bold text-theme-on-background">Account</text>
                <icon name="gear" class="text-theme-on-background" :size="20" @press="editProfile" />
            </row>

            <!-- Profile Section -->
            <row class="w-full items-center gap-4 p-4 rounded-xl bg-theme-surface border border-theme-outline mb-6">
                <column class="w-16 h-16 rounded-full bg-theme-primary items-center justify-center border-2 border-theme-outline">
                    <text class="text-[24px] font-bold text-theme-on-primary">A</text>
                </column>
                <column class="flex-1 gap-1">
                    <text class="text-lg font-semibold text-theme-on-surface">{{ $customerName }}</text>
                    <text class="text-[12px] text-theme-on-surface-variant">{{ $customerPhone }}</text>
                    <text class="text-[11px] text-theme-on-surface-variant">{{ $customerEmail }}</text>
                </column>
                <button class="w-10 h-10 rounded-full border border-theme-outline items-center justify-center" @press="editProfile">
                    <icon name="pencil" class="text-theme-brand" :size="18" />
                </button>
            </row>

            <!-- Personal Information -->
            <text class="text-lg font-semibold text-theme-on-background mb-3">Personal Information</text>
            <row class="w-full gap-3">
                <column class="flex-1 p-4 rounded-xl bg-theme-surface border border-theme-outline">
                    <text class="text-[11px] font-semibold text-theme-on-surface-variant uppercase tracking-wider">Name</text>
                    <text class="text-[14px] font-medium text-theme-on-surface">{{ $customerName }}</text>
                </column>
                <column class="flex-1 p-4 rounded-xl bg-theme-surface border border-theme-outline">
                    <text class="text-[11px] font-semibold text-theme-on-surface-variant uppercase tracking-wider">Phone</text>
                    <text class="text-[14px] font-medium text-theme-on-surface">{{ $customerPhone }}</text>
                </column>
            </row>

            <!-- Saved Addresses -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-lg font-semibold text-theme-on-background">Saved Addresses</text>
                <text class="text-[12px] font-medium text-theme-brand" @press="manageAddresses">Manage →</text>
            </row>
            @foreach ($addresses as $address)
                <row class="w-full items-center justify-between p-4 rounded-xl bg-theme-surface border border-theme-outline mb-2">
                    <column class="gap-1">
                        <text class="text-[12px] font-medium text-theme-on-surface">{{ $address['label'] }}</text>
                        <text class="text-[12px] text-theme-on-surface-variant">{{ $address['address'] }}</text>
                        @if ($address['isDefault'])
                            <badge variant="success" class="px-2 py-1 rounded-lg mt-1">
                                <text class="text-[12px] font-semibold text-theme-on-success">Default</text>
                            </badge>
                        @endif
                    </column>
                    <icon name="chevron.right" class="text-theme-on-surface-variant opacity-50" :size="16" />
                </row>
            @endforeach

            <!-- Order History -->
            <button class="w-full h-12 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4" @press="viewOrderHistory">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Order History</text>
                    <text class="text-[11px] text-theme-on-surface-variant">View your past orders</text>
                </column>
                <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
            </button>

            <!-- Payment Preferences -->
            <button class="w-full h-12 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-2" @press="paymentPreferences">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Payment Preferences</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Manage payment methods</text>
                </column>
                <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
            </button>

            <!-- Notification Preferences -->
            <button class="w-full h-12 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-2" @press="notificationPreferences">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Notification Preferences</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Manage alerts and notifications</text>
                </column>
                <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
            </button>

            <!-- Help & Support -->
            <button class="w-full h-12 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-2" @press="helpSupport">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Help & Support</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Contact customer support</text>
                </column>
                <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
            </button>

            <!-- About -->
            <button class="w-full h-12 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-2" @press="aboutFreshFreeze">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-on-surface">About FRESH FREEZE</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Learn more about us</text>
                </column>
                <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
            </button>

            <!-- Logout -->
            <button class="w-full h-12 rounded-xl border border-theme-destructive bg-theme-surface items-center justify-between px-4 mt-6 text-theme-destructive font-semibold" @press="logout">
                <column class="gap-1">
                    <text class="text-[14px] font-semibold text-theme-destructive">Logout</text>
                </column>
                <icon name="arrow.right.to.line" class="text-theme-destructive" :size="16" />
            </button>

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'account'])
</column>

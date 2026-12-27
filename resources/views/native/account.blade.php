@use('App\Icons\Ios')
@use('App\Icons\Android')

<column ref="account-screen" fill class="safe-area-top bg-theme-background">
    <scroll-view ref="account-scroll" class="w-full flex-1">
        <column class="w-full px-4 py-4 gap-4">

            <!-- Header -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[21px] font-bold text-theme-on-background">Account</text>
                <icon name="gear" class="text-theme-on-background" :size="20" @press="editProfile" a11y-label="Edit profile" />
            </row>

            <!-- Profile Section -->
            <row class="w-full items-center gap-3 p-3 rounded-xl bg-theme-surface border border-theme-outline mb-4">
                <column class="w-14 h-14 rounded-full bg-theme-primary items-center justify-center border-2 border-theme-outline">
                    <text class="text-[21px] font-bold text-theme-on-primary">A</text>
                </column>
                <column class="flex-1 gap-0.5">
                    <text class="text-[18px] font-semibold text-theme-on-surface">{{ $customerName }}</text>
                    <text class="text-[12px] text-theme-on-surface-variant">{{ $customerPhone }}</text>
                    <text class="text-[11px] text-theme-on-surface-variant">{{ $customerEmail }}</text>
                </column>
                <pressable class="w-10 h-10 rounded-full border border-theme-outline items-center justify-center" @press="editProfile">
                    <icon name="pencil" class="text-theme-brand" :size="18" />
                </pressable>
            </row>

            <!-- Personal Information -->
            <text class="text-[18px] font-semibold text-theme-on-background mb-3">Personal Information</text>
            <row class="w-full gap-2">
                <column class="flex-1 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                    <text class="text-[11px] font-semibold text-theme-on-surface-variant uppercase tracking-wider">Name</text>
                    <text class="text-[14px] font-medium text-theme-on-surface">{{ $customerName }}</text>
                </column>
                <column class="flex-1 p-3 rounded-xl bg-theme-surface border border-theme-outline">
                    <text class="text-[11px] font-semibold text-theme-on-surface-variant uppercase tracking-wider">Phone</text>
                    <text class="text-[14px] font-medium text-theme-on-surface">{{ $customerPhone }}</text>
                </column>
            </row>

            <!-- Saved Addresses -->
            <row class="w-full items-center justify-between mb-3">
                <text class="text-[18px] font-semibold text-theme-on-background">Saved Addresses</text>
                <text class="text-[12px] font-medium text-theme-brand" @press="manageAddresses">Manage →</text>
            </row>
            @foreach ($addresses as $address)
                <row class="w-full items-center justify-between p-3 rounded-xl bg-theme-surface border border-theme-outline mb-1.5">
                    <column class="gap-0.5">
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
            <pressable class="w-full h-11 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-1.5" @press="viewOrderHistory">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::ListBullet" :android="Android::List" class="text-theme-brand" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Order History</text>
                    <text class="text-[11px] text-theme-on-surface-variant">View your past orders</text>
                </column>
            </row>
            <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
        </pressable>

            <!-- Payment Preferences -->
<pressable class="w-full h-11 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-1.5" @press="paymentPreferences">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::Creditcard" :android="Android::CreditCard" class="text-theme-brand" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Payment Preferences</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Manage payment methods</text>
                </column>
            </row>
            <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
        </pressable>

            <!-- Notification Preferences -->
<pressable class="w-full h-11 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-1.5" @press="notificationPreferences">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::Bell" :android="Android::Notifications" class="text-theme-brand" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Notification Preferences</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Manage alerts and notifications</text>
                </column>
            </row>
            <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
        </pressable>

            <!-- Help & Support -->
<pressable class="w-full h-11 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-1.5" @press="helpSupport">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::QuestionmarkCircle" :android="Android::Help" class="text-theme-brand" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-on-surface">Help & Support</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Contact customer support</text>
                </column>
            </row>
            <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
        </pressable>

            <!-- About -->
<pressable class="w-full h-11 rounded-xl border border-theme-outline bg-theme-surface items-center justify-between px-4 mt-1.5" @press="aboutFreshFreeze">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::InfoCircle" :android="Android::Info" class="text-theme-brand" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-on-surface">About FRESH FREEZE</text>
                    <text class="text-[11px] text-theme-on-surface-variant">Learn more about us</text>
                </column>
            </row>
            <icon name="chevron.right" class="text-theme-on-surface-variant" :size="16" />
        </pressable>

            <!-- Logout -->
<pressable class="w-full h-11 rounded-xl border border-theme-destructive bg-theme-surface items-center justify-between px-4 mt-4 text-theme-destructive font-semibold" @press="logout">
            <row class="flex-1 items-center gap-3">
                <icon :ios="Ios::RectanglePortrait" :android="Android::Logout" class="text-theme-destructive" :size="20" />
                <column class="gap-0.5">
                    <text class="text-[14px] font-semibold text-theme-destructive">Logout</text>
                </column>
            </row>
            <icon name="arrow.right.to.line" class="text-theme-destructive" :size="16" />
        </pressable>

        </column>
    </scroll-view>

    @include('native.partials.bottom-nav', ['active' => 'account', 'cartCount' => 2])
</column>

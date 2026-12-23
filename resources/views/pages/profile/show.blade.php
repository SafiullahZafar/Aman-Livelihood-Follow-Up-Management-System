<x-layouts.app title="My Profile" :breadcrumbs="[['label' => 'My Profile']]">
    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-[#087F5B] text-white text-xl font-bold flex items-center justify-center shrink-0">
                {{ $currentUserInitials }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-[#182230]">{{ $currentUserName }}</h2>
                <p class="text-sm text-[#667085]">{{ $user->designation }} &bull; {{ $organizationName }}</p>
                <p class="text-xs text-[#667085] mt-1">{{ $currentUserEmail }}</p>
            </div>
        </div>

        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Account &amp; Role Permissions</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-[#667085]">Organization</dt>
                    <dd class="mt-0.5 font-semibold text-[#182230]">{{ $organizationName }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Assigned Role</dt>
                    <dd class="mt-0.5 font-semibold text-[#182230]">{{ $user->designation }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Session Mode</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $isGenericDemo ? 'Generic Demonstration Session' : 'Standard Organization Session' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Reference Date</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $demoDate->format('d F Y') }} (Asia/Karachi)</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>


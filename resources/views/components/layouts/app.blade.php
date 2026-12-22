@props([
    'title' => 'Dashboard',
    'breadcrumbs' => [],
])

<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F7F9]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Aman Livelihood Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="h-full font-sans text-[#182230] antialiased"
    x-data="{
        sidebarCollapsed: localStorage.getItem('awo_sidebar_collapsed') === 'true',
        mobileMenuOpen: false,
        resetModalOpen: false,
        toggleSidebar() {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem('awo_sidebar_collapsed', this.sidebarCollapsed);
        }
    }"
>
    <x-toast-notifications />

    <div class="min-h-screen flex bg-[#F5F7F9]">
        {{-- Mobile Drawer Backdrop --}}
        <div
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileMenuOpen = false"
            class="fixed inset-0 z-40 bg-[#152B3C]/50 backdrop-blur-xs lg:hidden no-print"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="[
                sidebarCollapsed ? 'lg:w-20' : 'lg:w-64',
                mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
            ]"
            class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-[#152B3C] text-white transition-all duration-200 ease-in-out no-print"
        >
            {{-- Organization Brand --}}
            <div class="flex items-center justify-between h-16 px-4 border-b border-white/10 shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-[10px] bg-[#087F5B] flex items-center justify-center shrink-0 shadow-xs">
                        <i data-lucide="sprout" class="w-5 h-5 text-white"></i>
                    </div>
                    <div x-show="!sidebarCollapsed" x-cloak class="min-w-0">
                        <div class="text-sm font-semibold tracking-tight text-white truncate">Aman Welfare</div>
                        <div class="text-[11px] text-slate-300 truncate">Livelihood Management</div>
                    </div>
                </a>
                <button
                    type="button"
                    @click="mobileMenuOpen = false"
                    class="lg:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 min-h-[44px] min-w-[44px] flex items-center justify-center"
                    aria-label="Close navigation"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                {{-- OVERVIEW --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Overview
                    </div>
                    <a
                        href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('dashboard') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                        title="Dashboard"
                    >
                        <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Dashboard</span>
                    </a>
                </div>

                {{-- PROGRAMME MANAGEMENT --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Programme Management
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('beneficiaries.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('beneficiaries.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Beneficiaries"
                        >
                            <i data-lucide="users" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Beneficiaries</span>
                        </a>
                        <a
                            href="{{ route('businesses.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('businesses.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Businesses"
                        >
                            <i data-lucide="store" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Businesses</span>
                        </a>
                    </div>
                </div>

                {{-- FIELD OPERATIONS --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Field Operations
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('follow-ups.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('follow-ups.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Follow-Up Visits"
                        >
                            <i data-lucide="clipboard-check" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Follow-Up Visits</span>
                        </a>
                        <a
                            href="{{ route('visit-schedule.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('visit-schedule.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Visit Schedule"
                        >
                            <i data-lucide="calendar-days" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Visit Schedule</span>
                        </a>
                        <a
                            href="{{ route('support-requests.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('support-requests.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Support Requests"
                        >
                            <i data-lucide="life-buoy" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Support Requests</span>
                        </a>
                    </div>
                </div>

                {{-- ANALYTICS (Programme Manager) --}}
                @if(auth()->user()->isProgrammeManager())
                    <div>
                        <div x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Analytics
                        </div>
                        <a
                            href="{{ route('reports.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-colors min-h-[44px] {{ request()->routeIs('reports.*') ? 'bg-[#087F5B] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            title="Progress Reports"
                        >
                            <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Progress Reports</span>
                        </a>
                    </div>
                @endif
            </nav>

            {{-- Sidebar Footer --}}
            <div class="p-3 border-t border-white/10 space-y-2 shrink-0">
                <div class="flex items-center gap-3 px-2 py-2 rounded-[10px] bg-white/5">
                    <div class="w-9 h-9 rounded-full bg-[#087F5B] text-white font-semibold text-xs flex items-center justify-center shrink-0">
                        {{ auth()->user()->avatar_initials }}
                    </div>
                    <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] text-slate-300 truncate">{{ auth()->user()->designation }}</div>
                    </div>
                </div>

                <button
                    type="button"
                    @click="resetModalOpen = true"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-[10px] text-xs font-medium text-amber-200 hover:bg-white/10 transition-colors min-h-[44px]"
                    title="Reset Demo"
                >
                    <i data-lucide="rotate-ccw" class="w-4 h-4 shrink-0"></i>
                    <span x-show="!sidebarCollapsed">Reset Demo</span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded-[10px] text-xs font-medium text-slate-300 hover:bg-white/10 hover:text-white transition-colors min-h-[44px]"
                        title="Logout"
                    >
                        <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div
            :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'"
            class="flex-1 flex flex-col min-w-0 transition-all duration-200 ease-in-out"
        >
            {{-- Top Navigation Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-[#E4E7EC] px-4 sm:px-6 flex items-center justify-between gap-4 no-print">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-2 rounded-[10px] border border-[#E4E7EC] text-[#667085] hover:text-[#182230] hover:bg-[#F5F7F9] min-h-[44px] min-w-[44px] flex items-center justify-center"
                        aria-label="Open menu"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <button
                        type="button"
                        @click="toggleSidebar()"
                        class="hidden lg:flex p-2 rounded-[10px] border border-[#E4E7EC] text-[#667085] hover:text-[#182230] hover:bg-[#F5F7F9] items-center justify-center"
                        aria-label="Toggle sidebar"
                    >
                        <i data-lucide="panel-left" class="w-4 h-4"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-semibold text-[#182230] truncate">{{ $title }}</h1>
                        @if(count($breadcrumbs) > 0)
                            <nav class="hidden sm:flex items-center gap-1.5 text-xs text-[#667085]" aria-label="Breadcrumb">
                                <a href="{{ route('dashboard') }}" class="hover:text-[#087F5B]">Home</a>
                                @foreach($breadcrumbs as $crumb)
                                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400"></i>
                                    @if(!empty($crumb['url']))
                                        <a href="{{ $crumb['url'] }}" class="hover:text-[#087F5B] truncate">{{ $crumb['label'] }}</a>
                                    @else
                                        <span class="text-[#182230] font-medium truncate">{{ $crumb['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    {{-- Demo Environment Badge --}}
                    <span class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#087F5B]/10 text-[#065F46] border border-[#087F5B]/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#087F5B]"></span>
                        Demo Environment — Fictional Data
                    </span>

                    {{-- Current Demonstration Date --}}
                    <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] text-xs font-medium text-[#182230]">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#087F5B]"></i>
                        <span>{{ $demoDate->format('d F Y') }}</span>
                    </div>

                    {{-- Notifications Dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            type="button"
                            @click="open = !open"
                            class="relative p-2 rounded-[10px] border border-[#E4E7EC] text-[#667085] hover:text-[#182230] hover:bg-[#F5F7F9] min-h-[44px] min-w-[44px] flex items-center justify-center"
                            aria-label="Notifications"
                        >
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            @if($demoNotifications->count() > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#DC2626] text-white text-[10px] font-semibold flex items-center justify-center">
                                    {{ $demoNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-[12px] shadow-lg border border-[#E4E7EC] py-2 z-50"
                        >
                            <div class="px-4 py-2 border-b border-[#E4E7EC] flex items-center justify-between">
                                <span class="text-xs font-semibold text-[#182230]">Notifications</span>
                                <span class="text-[11px] text-[#667085]">{{ $demoNotifications->count() }} active</span>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-[#E4E7EC]">
                                @forelse($demoNotifications as $item)
                                    <a href="{{ $item['url'] }}" class="block px-4 py-3 hover:bg-[#F5F7F9] transition-colors">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1 w-2 h-2 rounded-full shrink-0 {{ $item['badge_color'] === 'danger' ? 'bg-[#DC2626]' : ($item['badge_color'] === 'warning' ? 'bg-[#F59E0B]' : 'bg-[#2563EB]') }}"></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-xs font-medium text-[#182230] truncate">{{ $item['title'] }}</div>
                                                <div class="text-[11px] text-[#667085] mt-0.5">{{ $item['subtitle'] }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $item['date'] }}</div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-[#667085]">
                                        No pending support requests or overdue visits.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- User Profile Dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            type="button"
                            @click="open = !open"
                            class="flex items-center gap-2.5 p-1.5 pr-2.5 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] transition-colors min-h-[44px]"
                        >
                            <div class="w-8 h-8 rounded-full bg-[#087F5B] text-white text-xs font-semibold flex items-center justify-center shrink-0">
                                {{ auth()->user()->avatar_initials }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-semibold text-[#182230] leading-tight">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-[#667085] leading-tight">{{ auth()->user()->designation }}</div>
                            </div>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-[#667085] hidden sm:block"></i>
                        </button>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-2 w-60 bg-white rounded-[12px] shadow-lg border border-[#E4E7EC] py-2 z-50"
                        >
                            <div class="px-4 py-2 border-b border-[#E4E7EC]">
                                <div class="text-xs font-semibold text-[#182230]">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-[#667085]">{{ auth()->user()->email }}</div>
                            </div>

                            <form method="POST" action="{{ route('demo.switch-perspective') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-medium text-[#182230] hover:bg-[#F5F7F9] flex items-center gap-2">
                                    <i data-lucide="repeat" class="w-4 h-4 text-[#087F5B]"></i>
                                    <span>
                                        Switch to {{ auth()->user()->isProgrammeManager() ? 'Field Officer' : 'Programme Manager' }}
                                    </span>
                                </button>
                            </form>

                            <button
                                type="button"
                                @click="open = false; resetModalOpen = true"
                                class="w-full text-left px-4 py-2.5 text-xs font-medium text-[#182230] hover:bg-[#F5F7F9] flex items-center gap-2"
                            >
                                <i data-lucide="rotate-ccw" class="w-4 h-4 text-[#F59E0B]"></i>
                                <span>Reset Demo Data</span>
                            </button>

                            <div class="border-t border-[#E4E7EC] my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-medium text-[#DC2626] hover:bg-red-50 flex items-center gap-2">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 max-w-[1600px] w-full mx-auto">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <footer class="px-4 sm:px-6 py-4 border-t border-[#E4E7EC] bg-white text-xs text-[#667085] flex flex-col sm:flex-row items-center justify-between gap-2 no-print">
                <div>Aman Welfare Organization &mdash; Livelihood Follow-Up Management System</div>
                <div>Developed by <span class="font-semibold text-[#182230]">Pixora Softtech</span></div>
            </footer>
        </div>
    </div>

    {{-- Reset Demo Confirmation Modal --}}
    <x-confirm-modal
        show="resetModalOpen"
        title="Reset Demonstration Data?"
        message="This will restore your isolated demonstration workspace to the original 3-month baseline for Fatima Home Tailoring. Any custom edits you made in this session will be cleared."
        confirmText="Yes, Reset Demo"
        confirmClass="bg-[#DC2626] hover:bg-red-700 text-white"
        :action="route('demo.reset')"
    />

    @stack('scripts')
</body>
</html>

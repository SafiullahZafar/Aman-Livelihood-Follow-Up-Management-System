@props([
    'title' => 'Programme Dashboard',
    'breadcrumbs' => [],
])

<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F7F9]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ $title }} — {{ $organizationName ?? 'Demo Welfare' }} Livelihood Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>aside nav::-webkit-scrollbar { display: none; }</style>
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
            class="fixed inset-0 z-40 bg-[#1A2332]/50 backdrop-blur-xs lg:hidden no-print"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="[
                sidebarCollapsed ? 'lg:w-20' : 'lg:w-64',
                mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
            ]"
            class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col text-white transition-all duration-200 ease-in-out no-print overflow-hidden"
            style="background: #F0F2F5;"
        >
            {{-- Organization Brand --}}
            <div class="flex items-center justify-between h-16 px-4 shrink-0" style="border-bottom: 1px solid rgba(0,0,0,0.08);">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('images/logos/logo-icon.svg') }}" alt="{{ $shortOrganizationName ?? 'Demo Welfare' }}" class="w-9 h-9 rounded-[10px] shrink-0">
                    <div x-show="!sidebarCollapsed" x-cloak class="min-w-0">
                        <div class="text-sm font-semibold tracking-tight truncate" style="color:#1A2332;">{{ $shortOrganizationName ?? 'Demo Welfare' }}</div>
                        <div class="text-[11px] truncate" style="color: rgba(0,0,0,0.65);">Livelihood Management</div>
                    </div>
                </a>
                <button
                    type="button"
                    @click="mobileMenuOpen = false"
                    class="lg:hidden p-2 rounded-lg min-h-[44px] min-w-[44px] flex items-center justify-center"
                    style="color: rgba(0,0,0,0.55);"
                    aria-label="Close navigation"
                >
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4">
                {{-- OVERVIEW --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-2 mb-1.5 text-[10px] font-normal uppercase tracking-widest" style="color: rgba(0,0,0,0.65);">
                        Overview
                    </div>
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                        style="{{ request()->routeIs('dashboard') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                        onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                        title="Programme Dashboard"
                    >
                        <i data-lucide="layout-dashboard" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('dashboard') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                        <span x-show="!sidebarCollapsed" class="truncate">Programme Dashboard</span>
                    </a>
                </div>

                {{-- PROGRAMME MANAGEMENT --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-2 mb-1.5 text-[10px] font-normal uppercase tracking-widest" style="color: rgba(0,0,0,0.65);">
                        Programme Management
                    </div>
                    <div class="space-y-0.5">
                        @if(auth()->user()->canAccessModule('programmes'))
                        <a href="{{ route('programmes.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('programmes.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Programmes"
                        >
                            <i data-lucide="layers" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('programmes.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Programmes</span>
                        </a>
                        @endif
                        @if(auth()->user()->canAccessModule('beneficiaries'))
                        <a href="{{ route('beneficiaries.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('beneficiaries.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Beneficiaries"
                        >
                            <i data-lucide="users" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('beneficiaries.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Beneficiaries</span>
                        </a>
                        @endif
                        @if(auth()->user()->canAccessModule('businesses'))
                        <a href="{{ route('businesses.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('businesses.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Supported Businesses"
                        >
                            <i data-lucide="store" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('businesses.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Supported Businesses</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- FIELD OPERATIONS --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-2 mb-1.5 text-[10px] font-normal uppercase tracking-widest" style="color: rgba(0,0,0,0.65);">
                        Field Operations
                    </div>
                    <div class="space-y-0.5">
                        @if(auth()->user()->canAccessModule('follow_ups'))
                        <a href="{{ route('follow-ups.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('follow-ups.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Field Follow-Ups"
                        >
                            <i data-lucide="clipboard-check" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('follow-ups.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Field Follow-Ups</span>
                        </a>
                        @endif
                        @if(auth()->user()->canAccessModule('visit_schedule'))
                        <a href="{{ route('visit-schedule.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('visit-schedule.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Visit Schedule"
                        >
                            <i data-lucide="calendar-days" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('visit-schedule.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Visit Schedule</span>
                        </a>
                        @endif
                        @if(auth()->user()->canAccessModule('support_requests'))
                        <a href="{{ route('support-requests.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('support-requests.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Assistance Requests"
                        >
                            <i data-lucide="life-buoy" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('support-requests.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Assistance Requests</span>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- REPORTING --}}
                @if(auth()->user()->canAccessModule('reports'))
                    <div>
                        <div x-show="!sidebarCollapsed" class="px-2 mb-1.5 text-[10px] font-normal uppercase tracking-widest" style="color: rgba(0,0,0,0.65);">
                            Reporting
                        </div>
                        <a href="{{ route('reports.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('reports.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="Programme Impact Reports"
                        >
                            <i data-lucide="bar-chart-3" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('reports.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Programme Impact Reports</span>
                        </a>
                    </div>
                @endif

                {{-- ACCOUNT --}}
                <div>
                    <div x-show="!sidebarCollapsed" class="px-2 mb-1.5 text-[10px] font-normal uppercase tracking-widest" style="color: rgba(0,0,0,0.65);">
                        Account
                    </div>
                    <div class="space-y-0.5">
                        @if(auth()->user()->isProgrammeManager())
                            <a href="{{ route('officer-access.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                                style="{{ request()->routeIs('officer-access.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                                onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                                title="Field Officer Management"
                            >
                                <i data-lucide="shield-check" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('officer-access.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Field Officer Management</span>
                            </a>
                        @endif
                        <a href="{{ route('profile.show') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="{{ request()->routeIs('profile.*') ? 'background: #1A2332; color: #D2FF4C;' : 'color: #2D3340;' }}"
                            onmouseover="if(this.style.color!='rgb(210, 255, 76)')this.style.background='rgba(0,0,0,0.07)'" onmouseout="if(this.style.color!='rgb(210, 255, 76)')this.style.background='transparent'"
                            title="My Profile"
                        >
                            <i data-lucide="user-circle" class="shrink-0" style="width:18px;height:18px;{{ request()->routeIs('profile.*') ? 'color:#D2FF4C;' : 'color:#2D3340;' }}"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">My Profile</span>
                        </a>

                        @if($isGenericDemo ?? false)
                            <form method="POST" action="{{ route('demo.switch-perspective') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                                    style="color: #2D3340;"
                                    onmouseover="this.style.background='rgba(0,0,0,0.07)'" onmouseout="this.style.background='transparent'"
                                    title="Switch Demo Role"
                                >
                                    <i data-lucide="repeat" class="shrink-0" style="width:18px;height:18px;color:#2D3340;"></i>
                                    <span x-show="!sidebarCollapsed" class="truncate">Switch Demo Role</span>
                                </button>
                            </form>
                        @endif

                        <button type="button" @click="resetModalOpen = true"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                            style="color: #1A2332;"
                            onmouseover="this.style.background='rgba(0,0,0,0.07)'" onmouseout="this.style.background='transparent'"
                            title="Reset Demo"
                        >
                            <i data-lucide="rotate-ccw" class="shrink-0" style="width:18px;height:18px;color:#1A2332;"></i>
                            <span x-show="!sidebarCollapsed" class="truncate">Reset Demo</span>
                        </button>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-[10px] text-sm font-medium transition-all min-h-[44px]"
                                style="color: #DC2626;"
                                onmouseover="this.style.background='rgba(220,38,38,0.08)'" onmouseout="this.style.background='transparent'"
                                title="Logout"
                            >
                                <i data-lucide="log-out" class="shrink-0" style="width:18px;height:18px;color:#DC2626;"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            {{-- Sidebar Footer Profile --}}
            <div class="p-3 shrink-0" style="border-top: 1px solid rgba(0,0,0,0.08);">
                <div class="flex items-center gap-3 px-2 py-2 rounded-[10px]" style="background: rgba(0,0,0,0.04);">
                    <div class="w-8 h-8 rounded-lg text-[11px] font-bold flex items-center justify-center shrink-0" style="background:#1A2332; color:#D2FF4C;">
                        {{ $currentUserInitials ?? 'DM' }}
                    </div>
                    <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                        <div class="text-xs font-semibold truncate" style="color:#1A2332;">{{ $currentUserName ?? 'Demo' }}</div>
                        <div class="text-[11px] truncate" style="color: rgba(0,0,0,0.65);">{{ auth()->user()->designation }}</div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div
            :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'"
            class="flex-1 flex flex-col min-w-0 transition-all duration-200 ease-in-out"
        >
            {{-- Top Navigation Bar --}}
            <header class="sticky top-0 z-30 h-16 px-4 sm:px-6 flex items-center justify-between gap-4 no-print" style="background:#F5F7F9; border-bottom:1px solid #E8EAED;">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-[#E4E7EC] text-[#1A2332] min-h-[44px] min-w-[44px] flex items-center justify-center"
                        onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'"
                        aria-label="Open menu"
                    >
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <button
                        type="button"
                        @click="toggleSidebar()"
                        class="hidden lg:flex p-2 rounded-xl border border-[#E4E7EC] text-[#1A2332] items-center justify-center"
                        onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'"
                        aria-label="Toggle sidebar"
                    >
                        <i data-lucide="panel-left" class="w-4 h-4"></i>
                    </button>

                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-semibold text-[#1A2332] truncate">{{ $title }}</h1>
                        @if(count($breadcrumbs) > 0)
                            <nav class="hidden sm:flex items-center gap-1.5 text-xs" aria-label="Breadcrumb">
                                <a href="{{ route('dashboard') }}" style="color:#9CA3AF;" onmouseover="this.style.color='#1A2332'" onmouseout="this.style.color='#9CA3AF'">Home</a>
                                @foreach($breadcrumbs as $crumb)
                                    <i data-lucide="chevron-right" class="w-3 h-3" style="color:#D1D5DB;"></i>
                                    @if(!empty($crumb['url']))
                                        <a href="{{ $crumb['url'] }}" style="color:#9CA3AF;" onmouseover="this.style.color='#1A2332'" onmouseout="this.style.color='#9CA3AF'" class="truncate">{{ $crumb['label'] }}</a>
                                    @else
                                        <span class="font-semibold truncate" style="color:#1A2332;">{{ $crumb['label'] }}</span>
                                    @endif
                                @endforeach
                            </nav>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    {{-- Demo Badge --}}
                    <span class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                          style="background:#1A2332; color:#D2FF4C;">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D2FF4C] animate-pulse inline-block"></span>
                        Demo &mdash; Fictional Data
                    </span>

                    {{-- Demo Date --}}
                    <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-[#E4E7EC] text-xs font-medium"
                         style="background:#F0F2F5; color:#1A2332;">
                        <i data-lucide="calendar" style="width:13px;height:13px;color:#1A2332;"></i>
                        <span>{{ $demoDate->format('d F Y') }}</span>
                    </div>

                    {{-- Notifications Dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            type="button"
                            @click="open = !open"
                            class="relative p-2 rounded-xl border border-[#E4E7EC] min-h-[40px] min-w-[40px] flex items-center justify-center transition-all"
                            style="color:#1A2332;"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'"
                            aria-label="Notifications"
                        >
                            <i data-lucide="bell" class="w-4 h-4"></i>
                            @if($demoNotifications->count() > 0)
                                <span class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full text-white text-[10px] font-bold flex items-center justify-center" style="background:#1A2332;">
                                    {{ $demoNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" x-cloak x-transition
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-xl border border-[#E4E7EC] py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-[#E4E7EC] flex items-center justify-between">
                                <span class="text-xs font-bold text-[#1A2332]">Notifications</span>
                                <span class="text-[11px] text-[#9CA3AF]">{{ $demoNotifications->count() }} active</span>
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-[#F3F4F6]">
                                @forelse($demoNotifications as $item)
                                    <a href="{{ $item['url'] }}" class="block px-4 py-3 transition-colors"
                                       onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1 w-2 h-2 rounded-full shrink-0" style="background:{{ $item['badge_color'] === 'danger' ? '#DC2626' : ($item['badge_color'] === 'warning' ? '#AEB2BC' : '#1A2332') }};"></span>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-xs font-semibold text-[#1A2332] truncate">{{ $item['title'] }}</div>
                                                <div class="text-[11px] text-[#9CA3AF] mt-0.5">{{ $item['subtitle'] }}</div>
                                                <div class="text-[11px] text-[#AEB2BC] mt-0.5">{{ $item['date'] }}</div>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-[#9CA3AF]">No pending assistance requests or scheduled visits.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- User Profile Dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button
                            type="button"
                            @click="open = !open"
                            class="flex items-center gap-2.5 p-1.5 pr-2.5 rounded-xl border border-[#E4E7EC] transition-all min-h-[40px]"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'"
                        >
                            <div class="w-7 h-7 rounded-lg text-[11px] font-bold flex items-center justify-center shrink-0" style="background:#1A2332; color:#D2FF4C;">
                                {{ $currentUserInitials ?? 'DM' }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-semibold leading-tight" style="color:#1A2332;">{{ $currentUserName ?? 'Demo' }}</div>
                                <div class="text-[10px] leading-tight" style="color:#9CA3AF;">{{ auth()->user()->designation }}</div>
                            </div>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 hidden sm:block" style="color:#9CA3AF;"></i>
                        </button>

                        <div x-show="open" x-cloak x-transition
                             class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-[#E4E7EC] py-2 z-50">
                            <div class="px-4 py-3 border-b border-[#E4E7EC]">
                                <div class="text-xs font-bold" style="color:#1A2332;">{{ $currentUserName ?? 'Demo' }}</div>
                                <div class="text-[11px] mt-0.5" style="color:#9CA3AF;">{{ $currentUserEmail ?? '' }}</div>
                            </div>

                            <a href="{{ route('profile.show') }}" class="w-full text-left px-4 py-2.5 text-xs font-medium flex items-center gap-2 transition-colors"
                               style="color:#1A2332;"
                               onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                <i data-lucide="user-circle" style="width:14px;height:14px;color:#1A2332;"></i>
                                My Profile
                            </a>

                            @if($isGenericDemo ?? false)
                                <form method="POST" action="{{ route('demo.switch-perspective') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-medium flex items-center gap-2 transition-colors"
                                            style="color:#1A2332;"
                                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                        <i data-lucide="repeat" style="width:14px;height:14px;color:#1A2332;"></i>
                                        Switch to {{ auth()->user()->isProgrammeManager() ? 'Field Officer' : 'Programme Manager' }}
                                    </button>
                                </form>
                            @endif

                            <button type="button" @click="open = false; resetModalOpen = true"
                                    class="w-full text-left px-4 py-2.5 text-xs font-medium flex items-center gap-2 transition-colors"
                                    style="color:#1A2332;"
                                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                <i data-lucide="rotate-ccw" style="width:14px;height:14px;color:#AEB2BC;"></i>
                                <span>Reset Demo Data</span>
                            </button>

                            <div class="border-t border-[#E4E7EC] my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-medium flex items-center gap-2 transition-colors"
                                        style="color:#DC2626;"
                                        onmouseover="this.style.background='#FEF2F2'" onmouseout="this.style.background='transparent'">
                                    <i data-lucide="log-out" style="width:14px;height:14px;"></i>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 px-4 sm:px-6 pt-10 pb-9 max-w-[1600px] w-full mx-auto">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <footer class="px-4 sm:px-6 py-4 border-t border-[#E4E7EC] bg-white text-xs text-[#667085] flex flex-col sm:flex-row items-center justify-between gap-2 no-print">
                <div>{{ $organizationName ?? 'Demo Welfare' }} &mdash; Livelihood Follow-Up Management System</div>
                <div>Developed by <span class="font-semibold text-[#1A2332]">Pixora Softtech</span></div>
            </footer>
        </div>
    </div>

    {{-- Reset Demo Confirmation Modal --}}
    <x-confirm-modal
        show="resetModalOpen"
        title="Reset Demonstration Data?"
        message="This will restore your isolated demonstration workspace to the original 3-month baseline. Any custom edits you made in this session will be cleared."
        confirmText="Yes, Reset Demo"
        confirmClass="bg-[#DC2626] hover:bg-red-700 text-white"
        :action="route('demo.reset')"
    />

    @stack('scripts')
</body>
</html>

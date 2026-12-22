<x-layouts.guest title="Demo Sign In">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Left Section: Brand & Overview --}}
        <div class="lg:w-1/2 bg-[#152B3C] text-white p-8 sm:p-12 lg:p-16 flex flex-col justify-between relative overflow-hidden">
            {{-- Subtle Abstract Geometric Pattern --}}
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <svg class="w-full h-full" viewBox="0 0 600 600" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="520" cy="80" r="180" stroke="#087F5B" stroke-width="40" />
                    <circle cx="100" cy="520" r="140" stroke="#087F5B" stroke-width="30" />
                </svg>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-[12px] bg-[#087F5B] flex items-center justify-center shadow-sm">
                        <i data-lucide="sprout" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <div class="text-base font-semibold tracking-tight">Aman Welfare Organization</div>
                        <div class="text-xs text-slate-300">Pakistan &mdash; Livelihood Programmes</div>
                    </div>
                </div>

                <div class="mt-12 max-w-lg">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-[#087F5B]/20 text-emerald-200 border border-[#087F5B]/40">
                        Demo Environment &mdash; Fictional Data
                    </span>
                    <h1 class="mt-5 text-2xl sm:text-3xl font-bold tracking-tight leading-snug">
                        Aman Livelihood Follow-Up Management System
                    </h1>
                    <p class="mt-4 text-sm text-slate-300 leading-relaxed">
                        A focused monitoring platform helping field officers track small businesses established through welfare and women's livelihood programmes, record monthly progress, and coordinate timely support.
                    </p>
                </div>

                <div class="mt-10 space-y-5 max-w-lg">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-[10px] bg-white/10 flex items-center justify-center shrink-0">
                            <i data-lucide="clipboard-check" class="w-4 h-4 text-emerald-300"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Structured Field Follow-Ups</div>
                            <div class="text-xs text-slate-300 mt-0.5">Mobile-first 6-step visit checklist capturing operations, PKR financials, and challenges.</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-[10px] bg-white/10 flex items-center justify-center shrink-0">
                            <i data-lucide="trending-up" class="w-4 h-4 text-emerald-300"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Three-Month Business Journey</div>
                            <div class="text-xs text-slate-300 mt-0.5">Track revenue, expenses, net profit, and customer growth from launch to stability.</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-[10px] bg-white/10 flex items-center justify-center shrink-0">
                            <i data-lucide="life-buoy" class="w-4 h-4 text-emerald-300"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Actionable Support Tracking</div>
                            <div class="text-xs text-slate-300 mt-0.5">Automatically route training and supply needs from field visits to programme management.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 mt-12 pt-6 border-t border-white/10 text-xs text-slate-400 flex items-center justify-between">
                <span>Demonstration Date: 22 December 2026</span>
                <span>Developed by <span class="text-white font-medium">Pixora Softtech</span></span>
            </div>
        </div>

        {{-- Right Section: Sign In & Demo Access --}}
        <div class="lg:w-1/2 bg-[#F5F7F9] flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md bg-white rounded-[14px] border border-[#E4E7EC] shadow-xs p-6 sm:p-8">
                <div>
                    <h2 class="text-xl font-bold text-[#182230]">Welcome Back</h2>
                    <p class="mt-1 text-sm text-[#667085]">Sign in to review the Aman Welfare livelihood demonstration.</p>
                </div>

                @if($gatePasswordConfigured && !$gateUnlocked)
                    <form method="POST" action="{{ route('demo.gate') }}" class="mt-6 space-y-4">
                        @csrf
                        <div class="p-4 rounded-[10px] bg-amber-50 border border-amber-200 text-xs text-amber-900">
                            This public demonstration is protected. Enter the private access password to unlock sign-in.
                        </div>
                        <div>
                            <label for="access_password" class="block text-xs font-medium text-[#182230] mb-1.5">Demonstration Access Password</label>
                            <input
                                id="access_password"
                                name="access_password"
                                type="password"
                                required
                                class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm focus:outline-none focus:ring-2 focus:ring-[#087F5B]/20 focus:border-[#087F5B] min-h-[44px]"
                                placeholder="Enter access password"
                            >
                        </div>
                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-sm font-semibold transition-colors min-h-[44px]"
                        >
                            Unlock Demonstration
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4" x-data="{ showPassword: false }">
                        @csrf
                        <div>
                            <label for="email" class="block text-xs font-medium text-[#182230] mb-1.5">Email Address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm focus:outline-none focus:ring-2 focus:ring-[#087F5B]/20 focus:border-[#087F5B] min-h-[44px]"
                                placeholder="name@amanwelfare.org.pk"
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-medium text-[#182230] mb-1.5">Password</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    class="w-full px-3.5 py-2.5 pr-11 rounded-[10px] border border-[#E4E7EC] text-sm focus:outline-none focus:ring-2 focus:ring-[#087F5B]/20 focus:border-[#087F5B] min-h-[44px]"
                                    placeholder="Enter your password"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-[#667085] hover:text-[#182230]"
                                    aria-label="Toggle password visibility"
                                >
                                    <i x-show="!showPassword" data-lucide="eye" class="w-4 h-4"></i>
                                    <i x-show="showPassword" x-cloak data-lucide="eye-off" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-xs text-[#667085] cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-[#E4E7EC] text-[#087F5B] focus:ring-[#087F5B]">
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-sm font-semibold transition-colors min-h-[44px]"
                        >
                            Sign In
                        </button>
                    </form>

                    {{-- Demonstration Access Section --}}
                    <div class="mt-7 pt-6 border-t border-[#E4E7EC]">
                        <div class="text-xs font-semibold uppercase tracking-wider text-[#667085] mb-3">
                            Demonstration Access (One-Click)
                        </div>
                        <div class="space-y-2.5">
                            <form method="POST" action="{{ route('demo.quick-login', 'programme_manager') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full p-3 rounded-[10px] border border-[#E4E7EC] hover:border-[#087F5B] hover:bg-[#087F5B]/5 transition-colors flex items-center justify-between text-left min-h-[44px]"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-[#152B3C] text-white text-xs font-semibold flex items-center justify-center">
                                            {{ $managerAccount['avatar_initials'] }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-[#182230]">Explore as Programme Manager</div>
                                            <div class="text-xs text-[#667085]">{{ $managerAccount['name'] }} &bull; Management &amp; Reports</div>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#087F5B]"></i>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('demo.quick-login', 'field_officer') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full p-3 rounded-[10px] border border-[#E4E7EC] hover:border-[#087F5B] hover:bg-[#087F5B]/5 transition-colors flex items-center justify-between text-left min-h-[44px]"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-[#087F5B] text-white text-xs font-semibold flex items-center justify-center">
                                            {{ $officerAccount['avatar_initials'] }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-[#182230]">Explore as Field Officer</div>
                                            <div class="text-xs text-[#667085]">{{ $officerAccount['name'] }} &bull; Conduct Visits &amp; Checklist</div>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="w-4 h-4 text-[#087F5B]"></i>
                                </button>
                            </form>
                        </div>

                        <p class="mt-4 text-[11px] text-[#667085] text-center">
                            Each visitor session gets an isolated demonstration workspace.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.guest>


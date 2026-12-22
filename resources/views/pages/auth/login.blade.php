<x-layouts.guest title="Sign In">
    <main class="min-h-screen lg:grid lg:grid-cols-2">
        <section
            aria-labelledby="brand-heading"
            class="relative isolate flex min-h-[480px] flex-col overflow-hidden bg-gradient-to-br from-[#102C26] via-[#152B3C] to-[#10243A] px-6 py-7 text-white sm:px-10 sm:py-9 lg:min-h-screen lg:px-14 lg:py-12 xl:px-20"
        >
            <div class="pointer-events-none absolute -right-28 -top-28 -z-10 h-96 w-96 rounded-full border-[48px] border-white/[0.04]"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-32 -z-10 h-[28rem] w-[28rem] rounded-full border-[56px] border-emerald-400/[0.06]"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#087F5B] shadow-lg shadow-black/15">
                    <i data-lucide="sprout" class="h-6 w-6 text-white"></i>
                </div>
                <div>
                    <div class="text-sm font-semibold tracking-tight sm:text-base">Aman Welfare Organization</div>
                    <div class="text-xs text-slate-300">Pakistan · Livelihood Programmes</div>
                </div>
            </div>

            <div class="relative z-10 my-auto max-w-xl py-14 lg:py-20">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-medium text-emerald-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Demonstration environment
                </span>
                <h1 id="brand-heading" class="mt-6 max-w-lg text-3xl font-semibold leading-tight tracking-tight sm:text-4xl xl:text-[2.75rem]">
                    Better follow-up. Stronger livelihoods.
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-6 text-slate-300 sm:text-base">
                    One clear view for field visits, business progress, and the support that helps each livelihood grow.
                </p>

                <div class="mt-9 grid gap-4 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-3.5 py-3">
                        <i data-lucide="clipboard-check" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-xs font-medium text-slate-100 sm:text-sm">Field follow-ups</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-3.5 py-3">
                        <i data-lucide="trending-up" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-xs font-medium text-slate-100 sm:text-sm">Business progress</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-3.5 py-3">
                        <i data-lucide="life-buoy" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-xs font-medium text-slate-100 sm:text-sm">Timely support</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex flex-col gap-2 border-t border-white/10 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <span>Demonstration Date: 21 December 2026</span>
                <span>Developed by <span class="font-medium text-white">Pixora Softtech</span></span>
            </div>
        </section>

        <section class="flex min-h-screen items-center bg-white px-6 py-12 sm:px-10 lg:px-14 xl:px-20">
            <div class="mx-auto w-full max-w-[440px] lg:mx-0">
                <div class="mb-8">
                    <div class="mb-5 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-[#087F5B]">
                        <i data-lucide="lock-keyhole" class="h-5 w-5"></i>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#087F5B]">Aman Livelihood</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight text-[#182230]">Welcome back</h2>
                    <p class="mt-2 text-sm leading-6 text-[#667085]">Sign in to continue to your workspace.</p>
                </div>

                @if($gatePasswordConfigured && !$gateUnlocked)
                    <form method="POST" action="{{ route('demo.gate') }}" class="space-y-5">
                        @csrf
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-5 text-amber-900">
                            This demonstration is protected. Enter the access password to continue.
                        </div>
                        <div>
                            <label for="access_password" class="mb-2 block text-sm font-medium text-[#182230]">Access password</label>
                            <input
                                id="access_password"
                                name="access_password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="min-h-12 w-full rounded-xl border border-[#D0D5DD] bg-white px-4 py-3 text-sm text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                placeholder="Enter access password"
                            >
                        </div>
                        <button
                            type="submit"
                            class="min-h-12 w-full rounded-xl bg-[#087F5B] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#065F46] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/20"
                        >
                            Unlock demonstration
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5" x-data="{ showPassword: false }">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-[#182230]">Email address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="min-h-12 w-full rounded-xl border border-[#D0D5DD] bg-white px-4 py-3 text-sm text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                placeholder="name@amanwelfare.org.pk"
                            >
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-[#182230]">Password</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    class="min-h-12 w-full rounded-xl border border-[#D0D5DD] bg-white py-3 pl-4 pr-12 text-sm text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                    placeholder="Enter your password"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-[#667085] transition hover:text-[#182230] focus:outline-none focus:text-[#087F5B]"
                                    aria-label="Toggle password visibility"
                                >
                                    <i x-show="!showPassword" data-lucide="eye" class="h-4 w-4"></i>
                                    <i x-show="showPassword" x-cloak data-lucide="eye-off" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#667085]">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#D0D5DD] text-[#087F5B] focus:ring-[#087F5B]">
                            <span>Remember me</span>
                        </label>

                        <button
                            type="submit"
                            class="min-h-12 w-full rounded-xl bg-[#087F5B] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#065F46] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/20"
                        >
                            Sign in
                        </button>
                    </form>

                    <div class="my-7 flex items-center gap-4" aria-hidden="true">
                        <div class="h-px flex-1 bg-[#EAECF0]"></div>
                        <span class="text-xs font-medium text-[#98A2B3]">OR EXPLORE THE DEMO</span>
                        <div class="h-px flex-1 bg-[#EAECF0]"></div>
                    </div>

                    <div class="space-y-3">
                        <form method="POST" action="{{ route('demo.quick-login', 'programme_manager') }}">
                            @csrf
                            <button
                                type="submit"
                                class="group flex min-h-[68px] w-full items-center justify-between gap-3 rounded-xl border border-[#E4E7EC] bg-white px-4 py-3 text-left transition hover:border-[#087F5B]/50 hover:bg-[#F8FCFA] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/10"
                            >
                                <span class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#152B3C] text-xs font-semibold text-white">{{ $managerAccount['avatar_initials'] }}</span>
                                    <span>
                                        <span class="block text-sm font-semibold text-[#182230]">Programme Manager</span>
                                        <span class="mt-0.5 block text-xs text-[#667085]">{{ $managerAccount['name'] }} · Reports &amp; oversight</span>
                                    </span>
                                </span>
                                <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-[#98A2B3] transition group-hover:translate-x-0.5 group-hover:text-[#087F5B]"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('demo.quick-login', 'field_officer') }}">
                            @csrf
                            <button
                                type="submit"
                                class="group flex min-h-[68px] w-full items-center justify-between gap-3 rounded-xl border border-[#E4E7EC] bg-white px-4 py-3 text-left transition hover:border-[#087F5B]/50 hover:bg-[#F8FCFA] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/10"
                            >
                                <span class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#087F5B] text-xs font-semibold text-white">{{ $officerAccount['avatar_initials'] }}</span>
                                    <span>
                                        <span class="block text-sm font-semibold text-[#182230]">Field Officer</span>
                                        <span class="mt-0.5 block text-xs text-[#667085]">{{ $officerAccount['name'] }} · Visits &amp; follow-ups</span>
                                    </span>
                                </span>
                                <i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-[#98A2B3] transition group-hover:translate-x-0.5 group-hover:text-[#087F5B]"></i>
                            </button>
                        </form>
                    </div>

                    <p class="mt-5 text-center text-xs leading-5 text-[#667085]">
                        Each demo role opens an isolated workspace with fictional data.
                    </p>
                @endif
            </div>
        </section>
    </main>
</x-layouts.guest>

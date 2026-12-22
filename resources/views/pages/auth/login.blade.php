<x-layouts.guest title="Sign In">
    <main class="min-h-screen lg:grid lg:grid-cols-2">
        <section
            aria-labelledby="brand-heading"
            class="relative isolate flex min-h-0 flex-col overflow-hidden bg-gradient-to-br from-[#102C26] via-[#152B3C] to-[#10243A] px-6 py-5 text-white sm:px-10 sm:py-6 lg:min-h-screen lg:px-14 lg:py-12 xl:px-20"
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

            <div class="relative z-10 my-auto hidden max-w-xl py-12 lg:block lg:py-16">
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

                <div class="mt-8 space-y-3">
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3">
                        <i data-lucide="clipboard-check" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-sm font-medium text-slate-100">Field follow-ups</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3">
                        <i data-lucide="trending-up" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-sm font-medium text-slate-100">Business progress</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3">
                        <i data-lucide="life-buoy" class="h-5 w-5 shrink-0 text-emerald-300"></i>
                        <span class="text-sm font-medium text-slate-100">Timely support</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 hidden flex-col gap-2 border-t border-white/10 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between lg:flex">
                <span>Demonstration Date: 21 December 2026</span>
                <span>Developed by <span class="font-medium text-white">Pixora Softtech</span></span>
            </div>
        </section>

        <section class="flex min-h-0 items-center justify-center bg-white px-6 py-8 sm:px-10 sm:py-10 lg:min-h-screen lg:px-14 lg:py-12 xl:px-20">
            <div class="mx-auto w-full max-w-[500px]">
                <header class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#087F5B]">Aman Livelihood</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#182230] sm:text-4xl">Welcome Back</h2>
                    <p class="mt-2 text-base text-[#667085]">Sign in to continue to your workspace.</p>
                </header>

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
                                class="min-h-14 w-full rounded-xl border border-[#D8DDE5] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                placeholder="Enter access password"
                            >
                        </div>
                        <button
                            type="submit"
                            class="min-h-14 w-full rounded-xl bg-black px-5 py-3.5 text-base font-semibold text-white transition hover:bg-[#202124] focus:outline-none focus:ring-4 focus:ring-black/15"
                        >
                            Unlock demonstration
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('login.submit') }}" class="space-y-5" x-data="{ showPassword: false }">
                        @csrf
                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-[#182230]">Email Address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="min-h-14 w-full rounded-xl border border-[#D8DDE5] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                placeholder="Email Address"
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
                                    class="min-h-14 w-full rounded-xl border border-[#D8DDE5] bg-white py-3.5 pl-5 pr-14 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#087F5B] focus:ring-4 focus:ring-[#087F5B]/10"
                                    placeholder="Password"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center px-5 text-[#667085] transition hover:text-[#182230] focus:outline-none focus:text-[#087F5B]"
                                    aria-label="Toggle password visibility"
                                >
                                    <i x-show="!showPassword" data-lucide="eye" class="h-5 w-5"></i>
                                    <i x-show="showPassword" x-cloak data-lucide="eye-off" class="h-5 w-5"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-[#667085]">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    @checked(old('remember'))
                                    class="h-4 w-4 rounded border-[#D0D5DD] text-[#087F5B] focus:ring-[#087F5B]"
                                >
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="min-h-14 w-full rounded-xl bg-black px-5 py-3.5 text-base font-semibold text-white shadow-sm transition hover:bg-[#202124] focus:outline-none focus:ring-4 focus:ring-black/15"
                        >
                            Sign In
                        </button>
                    </form>

                    <section aria-labelledby="demo-access-heading" class="mt-8">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <h3 id="demo-access-heading" class="text-sm font-semibold text-[#344054]">Explore the demo</h3>
                            <span class="text-xs text-[#667085]">Fictional data</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <form method="POST" action="{{ route('demo.quick-login', 'programme_manager') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex min-h-[60px] w-full items-center justify-center gap-2 rounded-xl border border-[#D8DDE5] bg-white px-3 py-3 text-sm font-medium text-[#344054] transition hover:border-[#98A2B3] hover:bg-[#F9FAFB] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/10"
                                >
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#152B3C] text-[10px] font-semibold text-white">{{ $managerAccount['avatar_initials'] }}</span>
                                    <span class="text-left leading-tight">Programme<br>Manager</span>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('demo.quick-login', 'field_officer') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex min-h-[60px] w-full items-center justify-center gap-2 rounded-xl border border-[#D8DDE5] bg-white px-3 py-3 text-sm font-medium text-[#344054] transition hover:border-[#98A2B3] hover:bg-[#F9FAFB] focus:outline-none focus:ring-4 focus:ring-[#087F5B]/10"
                                >
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#087F5B] text-[10px] font-semibold text-white">{{ $officerAccount['avatar_initials'] }}</span>
                                    <span class="text-left leading-tight">Field<br>Officer</span>
                                </button>
                            </form>
                        </div>
                    </section>
                @endif
            </div>
        </section>
    </main>
</x-layouts.guest>

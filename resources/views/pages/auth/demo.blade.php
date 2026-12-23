<x-layouts.guest title="Demo Welfare — Livelihood Follow-Up Management System">
    <main class="min-h-screen lg:grid lg:grid-cols-2">
        <section
            aria-labelledby="demo-brand-heading"
            class="relative isolate flex min-h-0 flex-col overflow-hidden bg-gradient-to-br from-[#0B0D09] via-[#11130E] to-[#070806] px-6 py-5 text-white sm:px-10 sm:py-6 lg:min-h-screen lg:px-14 lg:py-12 xl:px-20"
        >
            <div class="pointer-events-none absolute -right-28 -top-28 -z-10 h-96 w-96 rounded-full border-[48px] border-white/[0.04]"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-32 -z-10 h-[28rem] w-[28rem] rounded-full border-[56px] border-[#D2FF4C]/[0.06]"></div>

            <div class="relative z-10 flex items-center gap-3">
                <img src="{{ asset('images/logos/logo-icon.svg') }}" alt="Demo Welfare" class="h-11 w-11 rounded-xl shadow-lg shadow-black/15">
                <div>
                    <div class="text-sm font-semibold tracking-tight sm:text-base">Demo Welfare</div>
                    <div class="text-xs text-slate-300">Livelihood Follow-Up Management System</div>
                </div>
            </div>

            <div class="relative z-10 my-auto hidden max-w-xl py-12 lg:block lg:-translate-y-5 lg:py-16">
                <h1 id="demo-brand-heading" class="max-w-lg text-3xl font-semibold leading-tight tracking-tight sm:text-4xl xl:text-[2.75rem]">
                    Interactive Livelihood Programme Demo
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-6 text-slate-300 sm:text-base">
                    Explore how welfare organizations can manage beneficiaries, monitor supported businesses, conduct field visits and evaluate livelihood programme outcomes.
                </p>

                <div class="mt-8 space-y-3">
                    <div class="flex items-center gap-3">
                        <i data-lucide="clipboard-check" class="h-5 w-5 shrink-0 text-[#D2FF4C]"></i>
                        <span class="text-sm font-medium text-slate-100">Field follow-ups &amp; welfare assessments</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="trending-up" class="h-5 w-5 shrink-0 text-[#D2FF4C]"></i>
                        <span class="text-sm font-medium text-slate-100">Supported business progress &amp; impact reports</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="shield-check" class="h-5 w-5 shrink-0 text-[#D2FF4C]"></i>
                        <span class="text-sm font-medium text-slate-100">Isolated per-session demonstration workspace</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 hidden flex-col gap-2 border-t border-white/10 pt-5 text-xs text-[#D1D5DB] sm:flex-row sm:items-center sm:justify-between lg:flex">
                <span>Demo Environment &mdash; Fictional Data</span>
                <span>Developed by <span class="font-medium text-white">Pixora Softtech</span></span>
            </div>
        </section>

        <section class="flex min-h-0 items-center justify-center bg-white px-6 py-8 sm:px-10 sm:py-10 lg:min-h-screen lg:px-14 lg:py-12 xl:px-20">
            <div class="mx-auto w-full max-w-[500px]">
                <header class="mb-8">
                    <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#242718]">
                        <span class="h-2 w-2 rounded-full bg-[#D2FF4C]"></span>
                        Demo Welfare
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#182230] sm:text-4xl">Explore the Platform</h2>
                    <p class="mt-2 text-sm text-[#667085]">
                        This demonstration contains fictional information. Changes are isolated to your demonstration session.
                    </p>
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
                                class="min-h-14 w-full rounded-xl border border-[#E4E7EC] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#B7C963] focus:outline-none focus:ring-0 focus:shadow-none"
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
                    <div class="space-y-4">
                        <form method="POST" action="{{ route('demo.quick-login', 'programme_manager') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-[#E4E7EC] bg-white p-5 text-left transition hover:border-[#1A2332] hover:bg-[#F5F7F9] focus:outline-none focus:ring-2 focus:ring-[#1A2332]/20"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3.5">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#1A2332] text-xs font-bold text-[#D2FF4C]">
                                            PM
                                        </div>
                                        <div>
                                            <div class="text-base font-bold text-[#182230]">Explore as Programme Manager</div>
                                            <p class="mt-1 text-xs leading-relaxed text-[#667085]">
                                                Manage programmes, review all beneficiaries, monitor field officers, review assistance requests and explore overall programme performance.
                                            </p>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="mt-1 h-5 w-5 shrink-0 text-[#1A2332]"></i>
                                </div>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('demo.quick-login', 'field_officer') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full rounded-2xl border border-[#E4E7EC] bg-white p-5 text-left transition hover:border-[#1A2332] hover:bg-[#F5F7F9] focus:outline-none focus:ring-2 focus:ring-[#1A2332]/20"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3.5">
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#D2FF4C] text-xs font-bold text-[#1A2332]">
                                            FO
                                        </div>
                                        <div>
                                            <div class="text-base font-bold text-[#182230]">Explore as Field Officer</div>
                                            <p class="mt-1 text-xs leading-relaxed text-[#667085]">
                                                View assigned beneficiaries, conduct field follow-ups, record business progress and submit assistance requests.
                                            </p>
                                        </div>
                                    </div>
                                    <i data-lucide="arrow-right" class="mt-1 h-5 w-5 shrink-0 text-[#1A2332]"></i>
                                </div>
                            </button>
                        </form>
                    </div>
                @endif

                <div class="mt-8 flex items-center justify-between border-t border-[#E4E7EC] pt-5 text-xs text-[#667085]">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-[#1A2332] hover:underline">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                        Back to Login
                    </a>
                    <span>Developed by <strong class="text-[#1A2332]">Pixora Softtech</strong></span>
                </div>
            </div>
        </section>
    </main>
</x-layouts.guest>


<x-layouts.guest title="Reset Password">
    <main class="flex min-h-screen items-center justify-center bg-white px-6 py-10 sm:px-8">
        <section class="w-full max-w-[500px]">
            <a href="{{ route('login') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-[#667085] transition hover:text-[#182230]">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Back to sign in
            </a>

            <header class="mb-8">
                <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#242718]">
                    <span class="h-2 w-2 rounded-full bg-[#D2FF4C]"></span>
                    {{ config('demo.organization_name') }}
                </p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#182230] sm:text-4xl">Set a new password</h1>
                <p class="mt-3 text-base leading-6 text-[#667085]">Choose a new password for your account.</p>
            </header>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-[#182230]">Email Address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        autocomplete="email"
                        class="min-h-14 w-full rounded-xl border border-[#E4E7EC] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#B7C963] focus:outline-none focus:ring-0 focus:shadow-none"
                        placeholder="Email Address"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-[#182230]">New password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="min-h-14 w-full rounded-xl border border-[#E4E7EC] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#B7C963] focus:outline-none focus:ring-0 focus:shadow-none"
                        placeholder="At least 8 characters"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#182230]">Confirm new password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="min-h-14 w-full rounded-xl border border-[#E4E7EC] bg-white px-5 py-3.5 text-base text-[#182230] outline-none transition placeholder:text-[#98A2B3] focus:border-[#B7C963] focus:outline-none focus:ring-0 focus:shadow-none"
                        placeholder="Enter your new password again"
                    >
                </div>

                <button
                    type="submit"
                    class="min-h-14 w-full rounded-xl bg-black px-5 py-3.5 text-base font-semibold text-white transition hover:bg-[#202124] focus:outline-none focus:ring-4 focus:ring-black/15"
                >
                    Reset password
                </button>
            </form>
        </section>
    </main>
</x-layouts.guest>

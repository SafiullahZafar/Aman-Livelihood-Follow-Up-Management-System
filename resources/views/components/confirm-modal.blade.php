@props([
    'show',
    'title',
    'message',
    'confirmText' => 'Confirm',
    'confirmClass' => 'bg-[#1A2332] hover:bg-[#0D1420] text-white',
    'action',
    'method' => 'POST',
])

<div
    x-show="{{ $show }}"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50 backdrop-blur-xs no-print"
    @keydown.escape.window="{{ $show }} = false"
>
    <div
        @click.outside="{{ $show }} = false"
        class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6"
    >
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 text-[#1A2332] flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="text-base font-semibold text-[#182230]">{{ $title }}</h3>
                <p class="mt-1.5 text-sm text-[#667085] leading-relaxed">{{ $message }}</p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button
                type="button"
                @click="{{ $show }} = false"
                class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-sm font-medium text-[#182230] hover:bg-[#F5F7F9] min-h-[44px]"
            >
                Cancel
            </button>
            <form method="POST" action="{{ $action }}">
                @csrf
                @if(strtoupper($method) !== 'POST')
                    @method($method)
                @endif
                <button
                    type="submit"
                    class="px-4 py-2 rounded-[10px] text-sm font-medium min-h-[44px] {{ $confirmClass }}"
                >
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
</div>


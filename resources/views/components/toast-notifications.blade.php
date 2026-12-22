@if(session('success') || session('error') || $errors->any())
    <div
        x-data="{ visible: true }"
        x-show="visible"
        x-init="setTimeout(() => visible = false, 6000)"
        class="fixed bottom-4 right-4 z-50 max-w-sm w-full space-y-2 no-print"
    >
        @if(session('success'))
            <div class="bg-white border border-[#16A34A]/30 rounded-[12px] shadow-lg p-4 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-[#16A34A]/10 text-[#16A34A] flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
                <div class="flex-1 text-xs font-medium text-[#182230]">{{ session('success') }}</div>
                <button type="button" @click="visible = false" class="text-[#667085] hover:text-[#182230]">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-white border border-[#DC2626]/30 rounded-[12px] shadow-lg p-4 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-[#DC2626]/10 text-[#DC2626] flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </div>
                <div class="flex-1 text-xs font-medium text-[#182230]">{{ session('error') }}</div>
                <button type="button" @click="visible = false" class="text-[#667085] hover:text-[#182230]">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-white border border-[#DC2626]/30 rounded-[12px] shadow-lg p-4 flex items-start gap-3">
                <div class="w-6 h-6 rounded-full bg-[#DC2626]/10 text-[#DC2626] flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </div>
                <div class="flex-1 text-xs text-[#182230]">
                    <div class="font-semibold">Please check the form:</div>
                    <ul class="mt-1 list-disc list-inside text-[#667085]">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="visible = false" class="text-[#667085] hover:text-[#182230]">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif
    </div>
@endif


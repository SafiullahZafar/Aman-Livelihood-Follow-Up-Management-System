<x-layouts.app title="Field Officer Access" :breadcrumbs="[['label' => 'Field Officer Access']]">
    <div class="space-y-6">
        <header>
            <h2 class="text-xl font-bold text-[#182230]">Field Officer Module Access</h2>
            <p class="mt-1 text-sm text-[#667085]">
                Choose which existing modules and actions each officer can use. Officers remain limited to their assigned beneficiaries and businesses.
            </p>
        </header>

        <div class="space-y-3">
            @foreach($officers as $officer)
                @php($permissions = $officer->resolvedModulePermissions())
                <details class="overflow-hidden rounded-[12px] border border-[#E4E7EC] bg-white shadow-2xs" @if($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <span class="font-semibold text-[#182230]">{{ $officer->name }}</span>
                            <span class="ml-2 text-sm text-[#667085]">{{ $officer->designation }}</span>
                            <div class="mt-1 text-xs text-[#667085]">{{ $officer->email }}</div>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-[#667085]">
                            <span class="rounded-full bg-[#F5F7F9] px-3 py-1">{{ $officer->assigned_beneficiaries_count }} assigned beneficiaries</span>
                            <span class="rounded-full bg-[#F5F7F9] px-3 py-1">{{ $officer->assigned_businesses_count }} assigned businesses</span>
                        </div>
                    </summary>

                    <form method="POST" action="{{ route('officer-access.update', $officer) }}" class="border-t border-[#E4E7EC]">
                        @csrf
                        @method('PUT')
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[640px] text-left text-sm">
                                <thead class="bg-[#F5F7F9] text-[11px] uppercase tracking-wide text-[#667085]">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Module</th>
                                        @foreach(array_keys($modules['beneficiaries']['actions']) as $action)
                                            <th class="px-3 py-3 text-center font-semibold">{{ $action === 'delete' ? 'Archive / Cancel' : $modules['beneficiaries']['actions'][$action] }}</th>
                                        @endforeach
                                        <th class="px-3 py-3 text-center font-semibold">Export CSV</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E7EC]">
                                    @foreach($modules as $module => $definition)
                                        <tr>
                                            <th class="px-5 py-3 font-medium text-[#182230]">{{ $definition['label'] }}</th>
                                            @foreach(array_keys($modules['beneficiaries']['actions']) as $action)
                                                <td class="px-3 py-3 text-center">
                                                    @if(isset($definition['actions'][$action]))
                                                        <input type="hidden" name="permissions[{{ $module }}][{{ $action }}]" value="0">
                                                        <label class="inline-flex flex-col items-center gap-1">
                                                            <input
                                                                type="checkbox"
                                                                name="permissions[{{ $module }}][{{ $action }}]"
                                                                value="1"
                                                                @checked($permissions[$module][$action] ?? false)
                                                                class="h-4 w-4 rounded border-[#D0D5DD] text-[#1A2332] focus:ring-[#D2FF4C]"
                                                                aria-label="{{ $definition['label'] }}: {{ $definition['actions'][$action] }}"
                                                            >
                                                            <span class="text-[10px] leading-tight text-[#667085]">{{ $definition['actions'][$action] }}</span>
                                                        </label>
                                                    @else
                                                        <span class="text-[#D0D5DD]">&mdash;</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            @if(isset($definition['actions']['export']))
                                                <td class="px-3 py-3 text-center">
                                                    <input type="hidden" name="permissions[{{ $module }}][export]" value="0">
                                                    <label class="inline-flex flex-col items-center gap-1">
                                                        <input
                                                            type="checkbox"
                                                            name="permissions[{{ $module }}][export]"
                                                            value="1"
                                                            @checked($permissions[$module]['export'] ?? false)
                                                            class="h-4 w-4 rounded border-[#D0D5DD] text-[#1A2332] focus:ring-[#D2FF4C]"
                                                            aria-label="{{ $definition['label'] }}: Export CSV"
                                                        >
                                                        <span class="text-[10px] leading-tight text-[#667085]">Export CSV</span>
                                                    </label>
                                                </td>
                                            @else
                                                <td class="px-3 py-3 text-center text-[#D0D5DD]">&mdash;</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-end border-t border-[#E4E7EC] px-5 py-3">
                            <button type="submit" class="min-h-[40px] rounded-[10px] bg-[#1A2332] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0D1420]">
                                Save {{ $officer->name }} Access
                            </button>
                        </div>
                    </form>
                </details>
            @endforeach
        </div>
    </div>
</x-layouts.app>

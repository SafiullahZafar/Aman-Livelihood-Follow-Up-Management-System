<x-layouts.app title="Visit Schedule" :breadcrumbs="[['label' => 'Visit Schedule']]">
    <div
        x-data="{
            rescheduleModal: false,
            rescheduleAction: '',
            rescheduleDate: '',
            reschedulePurpose: '',
            rescheduleCode: '',
            openReschedule(action, date, purpose, code) {
                this.rescheduleAction = action;
                this.rescheduleDate = date;
                this.reschedulePurpose = purpose;
                this.rescheduleCode = code;
                this.rescheduleModal = true;
            }
        }"
        class="space-y-6"
    >
        {{-- Header & View Toggle --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#1A2332]">Visit Schedule</h2>
                <p class="mt-1 text-sm text-[#9CA3AF]">Fixed demonstration reference date: {{ $demoDate->format('d F Y') }}</p>
            </div>
            <div class="inline-flex rounded-xl border border-[#E4E7EC] bg-white p-1" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <a
                    href="{{ route('visit-schedule.index', ['view' => 'list', 'tab' => $tab, 'month' => $calendarMonth->format('Y-m')]) }}"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold min-h-[40px] inline-flex items-center gap-1.5 {{ $viewMode === 'list' ? 'text-white' : 'text-[#9CA3AF]' }}"
                    @if($viewMode === 'list') style="background:#1A2332; color:#fff;" @endif
                >
                    <i data-lucide="list" class="w-4 h-4"></i> List View
                </a>
                <a
                    href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->format('Y-m')]) }}"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold min-h-[40px] inline-flex items-center gap-1.5 {{ $viewMode === 'calendar' ? 'text-white' : 'text-[#9CA3AF]' }}"
                    @if($viewMode === 'calendar') style="background:#1A2332; color:#fff;" @endif
                >
                    <i data-lucide="calendar" class="w-4 h-4"></i> Calendar View
                </a>
            </div>
        </div>

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap gap-2">
            @foreach([
                'all' => 'All Visits',
                'today' => 'Today',
                'week' => 'This Week',
                'upcoming' => 'Upcoming',
                'overdue' => 'Overdue',
                'completed' => 'Completed',
            ] as $key => $label)
                <a
                    href="{{ route('visit-schedule.index', ['view' => $viewMode, 'tab' => $key, 'month' => $calendarMonth->format('Y-m')]) }}"
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold border min-h-[44px] inline-flex items-center"
                    @if($tab === $key)
                        style="background:#1A2332; color:#fff; border-color:#1A2332;"
                    @else
                        style="background:transparent; color:#9CA3AF; border-color:#E4E7EC;"
                        onmouseover="this.style.color='#1A2332'" onmouseout="this.style.color='#9CA3AF'"
                    @endif
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($viewMode === 'calendar')
            {{-- Calendar View --}}
            <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-hidden" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <div class="p-4 border-b border-[#E4E7EC] flex flex-wrap items-center justify-between gap-3">
                    <div class="text-base font-bold text-[#1A2332]">{{ $calendarMonth->format('F Y') }}</div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->copy()->subMonth()->format('Y-m')]) }}" class="px-3 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold min-h-[40px] inline-flex items-center"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i> Previous
                        </a>
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $demoDate->format('Y-m')]) }}" class="px-3 py-2 rounded-xl text-xs font-semibold min-h-[40px] inline-flex items-center"
                            style="background:#F0F2F5; color:#1A2332;">
                            Today (22 Dec)
                        </a>
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->copy()->addMonth()->format('Y-m')]) }}" class="px-3 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold min-h-[40px] inline-flex items-center"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                            Next <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 border-b border-[#E4E7EC] text-[11px] font-semibold text-center" style="background:#F0F2F5; color:#9CA3AF;">
                    @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                        <div class="py-2.5">{{ $dayName }}</div>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 divide-x divide-y divide-[#E4E7EC]">
                    @foreach($calendarDays as $day)
                        <div class="min-h-[100px] p-2 {{ $day['inMonth'] ? 'bg-white' : 'bg-[#F0F2F5]/60 text-slate-400' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold {{ $day['isDemoToday'] ? 'px-1.5 py-0.5 rounded-full' : '' }}"
                                    @if($day['isDemoToday']) style="background:#D2FF4C; color:#1A2332;" @endif>
                                    {{ $day['date']->day }}
                                </span>
                            </div>
                            <div class="mt-1.5 space-y-1">
                                @foreach($day['visits'] as $v)
                                    @php
                                        $pillClass = match ($v->visit_status) {
                                            'Completed' => 'bg-[#16A34A]/15 text-[#16A34A] border-[#16A34A]/30',
                                            'Overdue' => 'bg-[#DC2626]/15 text-[#DC2626] border-[#DC2626]/30',
                                            default => 'bg-[#1A2332]/10 text-[#1A2332] border-[#1A2332]/20',
                                        };
                                    @endphp
                                    <a href="{{ route('follow-ups.show', $v) }}" class="block px-1.5 py-1 rounded-[6px] border text-[11px] font-semibold truncate {{ $pillClass }}">
                                        {{ $v->visit_code }} &bull; M{{ $v->follow_up_number }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            {{-- List View --}}
            @if($visits->isEmpty())
                <x-empty-state icon="calendar-x" title="No visits in this view" description="There are no follow-up visits matching the selected schedule filter." />
            @else
                <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                                <th class="py-3 px-4">Visit Date</th>
                                <th class="py-3 px-4">Beneficiary</th>
                                <th class="py-3 px-4">Business</th>
                                <th class="py-3 px-4">Assigned Officer</th>
                                <th class="py-3 px-4">Visit #</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Purpose</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($visits as $visit)
                                <tr onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                    <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4 text-[#1A2332]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#1A2332]">Month {{ $visit->follow_up_number }} ({{ $visit->visit_code }})</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->purpose }}</td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                        @can('conduct', $visit)
                                            <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-white text-xs font-semibold"
                                                style="background:#1A2332;"
                                                onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                                Start Visit
                                            </a>
                                        @endcan
                                        @can('reschedule', $visit)
                                            <button
                                                type="button"
                                                @click="openReschedule('{{ route('visit-schedule.reschedule', $visit) }}', '{{ $visit->scheduled_date->format('Y-m-d') }}', @js($visit->purpose), '{{ $visit->visit_code }}')"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                                                onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'"
                                            >
                                                Reschedule
                                            </button>
                                        @endcan
                                        <a href="{{ route('follow-ups.show', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif

        {{-- Reschedule Modal --}}
        <div x-show="rescheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#152B3C]/50">
            <div @click.outside="rescheduleModal = false" class="bg-white rounded-2xl border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-bold text-[#1A2332]">Reschedule Visit <span x-text="rescheduleCode"></span></h3>
                <form method="POST" :action="rescheduleAction" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-[#1A2332] mb-1.5">New Scheduled Date *</label>
                        <input type="date" name="scheduled_date" x-model="rescheduleDate" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#1A2332] mb-1.5">Visit Purpose</label>
                        <input type="text" name="purpose" x-model="reschedulePurpose" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="rescheduleModal = false" class="px-4 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold min-h-[44px] text-[#1A2332]"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                            style="background:#1A2332;"
                            onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">Save Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>

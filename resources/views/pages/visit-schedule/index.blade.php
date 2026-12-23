<x-layouts.app title="Visit Schedule" :breadcrumbs="[['label' => 'Visit Schedule']]">
    <div
        x-data="{
            scheduleModal: false,
            rescheduleModal: false,
            rescheduleAction: '',
            rescheduleDate: '',
            reschedulePurpose: '',
            rescheduleCode: '',
            cancelModal: false,
            cancelAction: '',
            cancelCode: '',
            openReschedule(action, date, purpose, code) {
                this.rescheduleAction = action;
                this.rescheduleDate = date;
                this.reschedulePurpose = purpose;
                this.rescheduleCode = code;
                this.rescheduleModal = true;
            },
            openCancel(action, code) {
                this.cancelAction = action;
                this.cancelCode = code;
                this.cancelModal = true;
            }
        }"
        class="space-y-6"
    >
        {{-- Header & View Toggle --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Visit Schedule</h2>
                <p class="mt-1 text-sm text-[#667085]">Fixed demonstration date: {{ $demoDate->format('d F Y') }} (Asia/Karachi)</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()->canAccessModule('visit_schedule', 'create'))
                    <button type="button" @click="scheduleModal = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i> Schedule Visit
                    </button>
                @endif
                <div class="inline-flex rounded-[10px] border border-[#E4E7EC] bg-white p-1">
                    <a href="{{ route('visit-schedule.index', ['view' => 'list', 'tab' => $tab, 'month' => $calendarMonth->format('Y-m')]) }}" class="px-3.5 py-2 rounded-[8px] text-xs font-semibold min-h-[40px] inline-flex items-center gap-1.5 {{ $viewMode === 'list' ? 'bg-[#1A2332] text-white' : 'text-[#667085] hover:text-[#182230]' }}">
                        <i data-lucide="list" class="w-4 h-4"></i> List View
                    </a>
                    <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->format('Y-m')]) }}" class="px-3.5 py-2 rounded-[8px] text-xs font-semibold min-h-[40px] inline-flex items-center gap-1.5 {{ $viewMode === 'calendar' ? 'bg-[#1A2332] text-white' : 'text-[#667085] hover:text-[#182230]' }}">
                        <i data-lucide="calendar" class="w-4 h-4"></i> Calendar View
                    </a>
                </div>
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
                <a href="{{ route('visit-schedule.index', ['view' => $viewMode, 'tab' => $key, 'month' => $calendarMonth->format('Y-m')]) }}" class="px-3.5 py-2 rounded-[10px] text-xs font-semibold border transition-colors min-h-[44px] inline-flex items-center {{ $tab === $key ? 'bg-[#1A2332] text-white border-[#1A2332]' : 'bg-white text-[#667085] border-[#E4E7EC] hover:text-[#182230]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($viewMode === 'calendar')
            {{-- Calendar hidden on mobile — show list fallback --}}
            <div class="block sm:hidden">
                <div class="bg-white rounded-2xl border border-[#E4E7EC] p-4 text-center" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                    <i data-lucide="calendar" style="width:32px;height:32px;color:#AEB2BC;" class="mx-auto mb-3"></i>
                    <p class="text-sm font-semibold text-[#1A2332]">Calendar view is best on a larger screen.</p>
                    <p class="text-xs text-[#9CA3AF] mt-1 mb-4">Switch to List view to see your visits on mobile.</p>
                    <a href="{{ route('visit-schedule.index', ['view' => 'list', 'tab' => $tab, 'month' => $calendarMonth->format('Y-m')]) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold text-white"
                       style="background:#1A2332;">
                        <i data-lucide="list" class="w-4 h-4"></i> Switch to List View
                    </a>
                </div>
            </div>

            {{-- Full calendar — desktop only --}}
            <div class="hidden sm:block bg-white rounded-2xl border border-[#E4E7EC] overflow-hidden" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <div class="p-4 border-b border-[#E4E7EC] flex flex-wrap items-center justify-between gap-3">
                    <div class="text-base font-bold text-[#182230]">{{ $calendarMonth->format('F Y') }}</div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->copy()->subMonth()->format('Y-m')]) }}" class="px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold hover:bg-[#F5F7F9] min-h-[40px] inline-flex items-center">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i> Previous
                        </a>
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $demoDate->format('Y-m')]) }}" class="px-3 py-2 rounded-[10px] bg-[#1A2332]/10 text-[#0D1420] text-xs font-semibold min-h-[40px] inline-flex items-center">Today (22 Dec)</a>
                        <a href="{{ route('visit-schedule.index', ['view' => 'calendar', 'tab' => $tab, 'month' => $calendarMonth->copy()->addMonth()->format('Y-m')]) }}" class="px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold hover:bg-[#F5F7F9] min-h-[40px] inline-flex items-center">
                            Next <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-7 bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold text-[#667085] text-center">
                    @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)<div class="py-2.5">{{ $dayName }}</div>@endforeach
                </div>
                <div class="grid grid-cols-7 divide-x divide-y divide-[#E4E7EC]">
                    @foreach($calendarDays as $day)
                        <div class="min-h-[100px] p-2 {{ $day['inMonth'] ? 'bg-white' : 'bg-[#F5F7F9]/60 text-slate-400' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold {{ $day['isDemoToday'] ? 'px-1.5 py-0.5 rounded-full bg-[#1A2332] text-white' : '' }}">{{ $day['date']->day }}</span>
                            </div>
                            <div class="mt-1.5 space-y-1">
                                @foreach($day['visits'] as $v)
                                    @php
                                        $pillClass = match ($v->visit_status) {
                                            'Completed' => 'bg-[#16A34A]/15 text-[#16A34A] border-[#16A34A]/30',
                                            'Overdue' => 'bg-[#DC2626]/15 text-[#DC2626] border-[#DC2626]/30',
                                            default => 'bg-[#1A2332]/15 text-[#1A2332] border-[#1A2332]/30',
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
            </div>{{-- end hidden sm:block --}}
        @else
            @if($visits->isEmpty())
                <x-empty-state icon="calendar-x" title="No visits in this view" description="There are no field follow-ups matching the selected schedule filter." />
            @else
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                                <th class="py-3 px-4">Visit Date</th>
                                <th class="py-3 px-4">Beneficiary</th>
                                <th class="py-3 px-4">Supported Business</th>
                                <th class="py-3 px-4">Assigned Officer</th>
                                <th class="py-3 px-4">Visit #</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Purpose</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($visits as $visit)
                                <tr class="hover:bg-[#F5F7F9]/60">
                                    <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4 text-[#182230]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#182230]">Month {{ $visit->follow_up_number }} ({{ $visit->visit_code }})</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->purpose }}</td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                        @can('conduct', $visit)
                                            <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold hover:bg-[#0D1420]">
                                                {{ $visit->is_draft ? 'Continue Draft' : 'Start Visit' }}
                                            </a>
                                        @endcan
                                        @can('reschedule', $visit)
                                            <button type="button" @click="openReschedule('{{ route('visit-schedule.reschedule', $visit) }}', '{{ $visit->scheduled_date->format('Y-m-d') }}', @js($visit->purpose), '{{ $visit->visit_code }}')" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">Reschedule</button>
                                        @endcan
                                        @can('cancel', $visit)
                                            <button type="button" @click="openCancel('{{ route('visit-schedule.cancel', $visit) }}', '{{ $visit->visit_code }}')" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-red-200 text-xs font-semibold text-[#DC2626] hover:bg-red-50">Cancel</button>
                                        @endcan
                                        <a href="{{ route('follow-ups.show', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">
                                            {{ $visit->isCompleted() ? 'View Completed' : 'View' }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif

        {{-- Schedule Visit Modal --}}
        @if(auth()->user()->canAccessModule('visit_schedule', 'create'))
        <div x-show="scheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="scheduleModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6">
                <h3 class="text-base font-bold text-[#182230]">Schedule Field Follow-Up</h3>
                <form method="POST" action="{{ route('visit-schedule.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold mb-1">Supported Business &amp; Beneficiary *</label>
                        <select name="business_id" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($businesses as $biz)
                                <option value="{{ $biz->id }}">{{ $biz->name }} ({{ $biz->beneficiary->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Assigned Field Officer *</label>
                            <select name="assigned_officer_id" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                                @foreach($officers as $off)
                                    <option value="{{ $off->id }}">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $off->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div>
                            <label class="block text-xs font-semibold mb-1">Visit Number (Month #) *</label>
                            <input type="number" min="1" name="follow_up_number" value="5" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Scheduled Date *</label>
                            <input type="date" name="scheduled_date" value="{{ $demoDate->copy()->addMonths(2)->format('Y-m-d') }}" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Visit Purpose *</label>
                            <input type="text" name="purpose" value="Monthly Follow-Up Assessment" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Additional Instructions</label>
                        <textarea name="additional_instructions" rows="2" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="scheduleModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Schedule Visit</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Reschedule Modal --}}
        <div x-show="rescheduleModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="rescheduleModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-bold text-[#182230]">Reschedule Visit <span x-text="rescheduleCode"></span></h3>
                <form method="POST" :action="rescheduleAction" class="mt-4 space-y-4">
                    @csrf
                    <div><label class="block text-xs font-semibold mb-1.5">New Scheduled Date *</label><input type="date" name="scheduled_date" x-model="rescheduleDate" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]"></div>
                    <div><label class="block text-xs font-semibold mb-1.5">Visit Purpose</label><input type="text" name="purpose" x-model="reschedulePurpose" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]"></div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="rescheduleModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Save Schedule</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cancel Confirmation Modal --}}
        <div x-show="cancelModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="cancelModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-bold text-[#182230]">Cancel Scheduled Visit <span x-text="cancelCode"></span>?</h3>
                <p class="mt-2 text-sm text-[#667085]">Are you sure you want to cancel this scheduled follow-up visit?</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="cancelModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Keep Visit</button>
                    <form method="POST" :action="cancelAction">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#DC2626] text-white text-xs font-semibold min-h-[44px]">Yes, Cancel Visit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

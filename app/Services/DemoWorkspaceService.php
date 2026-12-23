<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\SupportRequest;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\BaselineDemoSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoWorkspaceService
{
    public const SESSION_KEY = 'demo_workspace_key';
    public const ORGANIZATION_WORKSPACE_KEY = 'organization_main';

    public static function demoNow(): Carbon
    {
        return Carbon::parse(config('demo.fixed_date', '2026-12-22'), 'Asia/Karachi')->startOfDay();
    }

    public static function nextVisitCode(DemoWorkspace $workspace): string
    {
        $number = $workspace->followUpVisits()->count() + 1;

        do {
            $code = 'VIS-' . str_pad((string) $number++, 3, '0', STR_PAD_LEFT);
        } while ($workspace->followUpVisits()->where('visit_code', $code)->exists());

        return $code;
    }

    public function ensureBaselineExists(): DemoWorkspace
    {
        $baseline = DemoWorkspace::where('is_baseline', true)->first();

        if (! $baseline) {
            app(BaselineDemoSeeder::class)->run();
            $baseline = DemoWorkspace::where('is_baseline', true)->firstOrFail();
        }

        return $baseline;
    }

    public function currentWorkspace(?Request $request = null): DemoWorkspace
    {
        $this->ensureBaselineExists();

        $session = $request ? $request->session() : session();
        $isGenericDemo = (bool) $session->get('demo_identity', false);

        if (! $isGenericDemo) {
            $orgWorkspace = DemoWorkspace::where('workspace_key', self::ORGANIZATION_WORKSPACE_KEY)
                ->where('is_baseline', false)
                ->first();

            if (! $orgWorkspace) {
                $orgWorkspace = $this->createIsolatedWorkspace(self::ORGANIZATION_WORKSPACE_KEY);
            } else {
                $orgWorkspace->update(['last_accessed_at' => now()]);
            }

            return $orgWorkspace;
        }

        $key = $session->get(self::SESSION_KEY);

        if ($key && $key !== self::ORGANIZATION_WORKSPACE_KEY) {
            $workspace = DemoWorkspace::where('workspace_key', $key)
                ->where('is_baseline', false)
                ->first();

            if ($workspace) {
                $workspace->update(['last_accessed_at' => now()]);
                return $workspace;
            }
        }

        $newKey = (string) Str::uuid();
        $workspace = $this->createIsolatedWorkspace($newKey);
        $session->put(self::SESSION_KEY, $newKey);

        return $workspace;
    }

    public function createIsolatedWorkspace(string $workspaceKey): DemoWorkspace
    {
        $baseline = $this->ensureBaselineExists();

        return DB::transaction(function () use ($baseline, $workspaceKey) {
            $workspace = DemoWorkspace::create([
                'workspace_key' => $workspaceKey,
                'is_baseline' => false,
                'last_accessed_at' => now(),
            ]);

            $this->cloneBaselineInto($baseline, $workspace);

            return $workspace;
        });
    }

    public function resetWorkspace(DemoWorkspace $workspace): void
    {
        $baseline = $this->ensureBaselineExists();

        DB::transaction(function () use ($baseline, $workspace) {
            $workspace->caseAssignments()->delete();
            $workspace->activityLogs()->delete();
            $workspace->supportRequests()->delete();
            $workspace->followUpVisits()->delete();
            $workspace->assistanceRecords()->delete();
            $workspace->businesses()->delete();
            $workspace->beneficiaries()->delete();
            $workspace->programmes()->delete();

            $this->cloneBaselineInto($baseline, $workspace);
            $workspace->update(['last_accessed_at' => now()]);
        });
    }

    public function reopenMonthThree(DemoWorkspace $workspace, ?User $actor = null): void
    {
        DB::transaction(function () use ($workspace, $actor) {
            $business = $workspace->businesses()->orderBy('id')->firstOrFail();

            $monthThree = $workspace->followUpVisits()
                ->where('business_id', $business->id)
                ->where('follow_up_number', 3)
                ->firstOrFail();

            $monthTwo = $workspace->followUpVisits()
                ->where('business_id', $business->id)
                ->where('follow_up_number', 2)
                ->first();

            $dependentVisits = $workspace->followUpVisits()
                ->where('business_id', $business->id)
                ->where('follow_up_number', '>=', 4)
                ->get();

            foreach ($dependentVisits as $depVisit) {
                $workspace->supportRequests()->where('follow_up_visit_id', $depVisit->id)->delete();
                $workspace->activityLogs()->where('follow_up_visit_id', $depVisit->id)->delete();
                $depVisit->delete();
            }

            $workspace->supportRequests()->where('follow_up_visit_id', $monthThree->id)->delete();
            $workspace->activityLogs()->where('follow_up_visit_id', $monthThree->id)->delete();

            $monthThree->update([
                'scheduled_date' => '2026-12-22',
                'visit_date' => null,
                'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
                'visit_type' => null,
                'purpose' => 'Month 3 Follow-Up Assessment',
                'previous_agreed_action' => $monthTwo?->next_agreed_action ?? 'Arrange additional supplies and introduce weekly stock monitoring.',
                'previous_action_completed' => null,
                'previous_action_remarks' => null,
                'is_operational' => null,
                'equipment_functional' => null,
                'equipment_used_regularly' => null,
                'beneficiary_active' => null,
                'raw_materials_available' => null,
                'has_operational_difficulties' => null,
                'operational_difficulties_description' => null,
                'customers_count' => null,
                'monthly_revenue' => null,
                'monthly_expenses' => null,
                'monthly_net_profit' => null,
                'performance_comparison' => null,
                'financial_remarks' => null,
                'has_challenges' => null,
                'challenge_description' => null,
                'requires_support' => false,
                'support_type' => null,
                'support_description' => null,
                'support_priority' => null,
                'welfare_independent_income' => null,
                'welfare_household_contribution' => null,
                'welfare_financial_situation' => null,
                'welfare_additional_assistance' => null,
                'welfare_new_skills' => null,
                'welfare_independent_management' => null,
                'welfare_equipment_effective' => null,
                'welfare_training_required' => null,
                'welfare_difficulties' => null,
                'welfare_assessment_notes' => null,
                'welfare_recommended_assistance' => null,
                'overall_business_status' => null,
                'officer_observations' => null,
                'beneficiary_feedback' => null,
                'recommended_action' => null,
                'next_agreed_action' => null,
                'responsible_person' => null,
                'next_follow_up_date' => null,
                'is_draft' => false,
                'draft_payload' => null,
                'submitted_at' => null,
                'cancelled_at' => null,
            ]);

            $this->recalculateBusinessFromVisits($business);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $business->beneficiary_id,
                'follow_up_visit_id' => $monthThree->id,
                'actor_id' => $actor?->id,
                'event_type' => 'demo_reopened',
                'title' => 'Month 3 Follow-Up Reopened for Demo',
                'description' => 'Month 3 visit (VIS-003) was reopened so you can experience the complete field officer checklist.',
                'occurred_at' => self::demoNow()->setTime(10, 0),
            ]);
        });
    }

    public function recalculateBusinessFromVisits(Business $business): void
    {
        $completedVisits = $business->followUpVisits()
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number')
            ->get();

        $latestCompleted = $completedVisits->last();
        $nextScheduled = $business->followUpVisits()
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->whereNull('cancelled_at')
            ->orderBy('scheduled_date')
            ->first();

        $initialAssistanceTotal = (int) $business->assistanceRecords()
            ->notArchived()
            ->where('assistance_stage', AssistanceRecord::STAGE_INITIAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        if ($latestCompleted) {
            $operationalStatus = $latestCompleted->is_operational === 'Temporarily Closed'
                ? 'Temporarily Closed'
                : ($latestCompleted->is_operational === 'No' ? 'Temporarily Closed' : 'Operational');

            $business->update([
                'initial_assistance_value' => $initialAssistanceTotal ?: $business->initial_assistance_value,
                'operational_status' => $operationalStatus,
                'progress_status' => $latestCompleted->overall_business_status ?? $business->progress_status,
                'latest_monthly_revenue' => (int) ($latestCompleted->monthly_revenue ?? 0),
                'latest_monthly_expenses' => (int) ($latestCompleted->monthly_expenses ?? 0),
                'latest_monthly_profit' => (int) ($latestCompleted->monthly_net_profit ?? 0),
                'latest_customer_count' => (int) ($latestCompleted->customers_count ?? 0),
                'next_agreed_action' => $latestCompleted->next_agreed_action,
                'next_action_responsible' => $latestCompleted->responsible_person,
                'next_visit_date' => $nextScheduled?->scheduled_date ?? $latestCompleted->next_follow_up_date,
            ]);
        } else {
            $business->update([
                'initial_assistance_value' => $initialAssistanceTotal ?: $business->initial_assistance_value,
                'operational_status' => 'Operational',
                'progress_status' => 'Under Assessment',
                'latest_monthly_revenue' => 0,
                'latest_monthly_expenses' => 0,
                'latest_monthly_profit' => 0,
                'latest_customer_count' => 0,
                'next_agreed_action' => null,
                'next_action_responsible' => null,
                'next_visit_date' => $nextScheduled?->scheduled_date,
            ]);
        }
    }

    private function cloneBaselineInto(DemoWorkspace $baseline, DemoWorkspace $target): void
    {
        $programmeMap = [];
        foreach ($baseline->programmes()->get() as $programme) {
            $copy = Programme::create([
                'demo_workspace_id' => $target->id,
                'code' => $programme->code,
                'name' => $programme->name,
                'category' => $programme->category,
                'description' => $programme->description,
                'objectives' => $programme->objectives,
                'target_beneficiaries' => $programme->target_beneficiaries,
                'province' => $programme->province,
                'district' => $programme->district,
                'city' => $programme->city,
                'starting_date' => $programme->starting_date,
                'expected_ending_date' => $programme->expected_ending_date,
                'assigned_manager_id' => $programme->assigned_manager_id,
                'status' => $programme->status,
                'archived_at' => $programme->archived_at,
            ]);
            $programmeMap[$programme->id] = $copy->id;
        }

        $beneficiaryMap = [];
        foreach ($baseline->beneficiaries()->get() as $beneficiary) {
            $copy = Beneficiary::create([
                'demo_workspace_id' => $target->id,
                'programme_id' => $programmeMap[$beneficiary->programme_id],
                'assigned_officer_id' => $beneficiary->assigned_officer_id,
                'beneficiary_code' => $beneficiary->beneficiary_code,
                'name' => $beneficiary->name,
                'gender' => $beneficiary->gender,
                'age_group' => $beneficiary->age_group,
                'city' => $beneficiary->city,
                'district' => $beneficiary->district,
                'province' => $beneficiary->province,
                'existing_skills' => $beneficiary->existing_skills,
                'employment_status' => $beneficiary->employment_status,
                'previous_occupation' => $beneficiary->previous_occupation,
                'previous_monthly_income' => $beneficiary->previous_monthly_income,
                'assistance_required' => $beneficiary->assistance_required,
                'livelihood_objectives' => $beneficiary->livelihood_objectives,
                'registration_date' => $beneficiary->registration_date,
                'enrollment_date' => $beneficiary->enrollment_date,
                'status' => $beneficiary->status,
                'general_remarks' => $beneficiary->general_remarks,
                'relevant_support_needs' => $beneficiary->relevant_support_needs,
                'archived_at' => $beneficiary->archived_at,
            ]);
            $beneficiaryMap[$beneficiary->id] = $copy->id;
        }

        $businessMap = [];
        foreach ($baseline->businesses()->get() as $business) {
            $copy = Business::create([
                'demo_workspace_id' => $target->id,
                'beneficiary_id' => $beneficiaryMap[$business->beneficiary_id],
                'programme_id' => $business->programme_id ? ($programmeMap[$business->programme_id] ?? null) : null,
                'assigned_officer_id' => $business->assigned_officer_id,
                'business_code' => $business->business_code,
                'name' => $business->name,
                'category' => $business->category,
                'description' => $business->description,
                'location' => $business->location,
                'province' => $business->province,
                'district' => $business->district,
                'city' => $business->city,
                'starting_date' => $business->starting_date,
                'initial_assistance_value' => $business->initial_assistance_value,
                'initial_assistance_summary' => $business->initial_assistance_summary,
                'operational_status' => $business->operational_status,
                'progress_status' => $business->progress_status,
                'latest_monthly_revenue' => $business->latest_monthly_revenue,
                'latest_monthly_expenses' => $business->latest_monthly_expenses,
                'latest_monthly_profit' => $business->latest_monthly_profit,
                'latest_customer_count' => $business->latest_customer_count,
                'next_agreed_action' => $business->next_agreed_action,
                'next_action_responsible' => $business->next_action_responsible,
                'next_visit_date' => $business->next_visit_date,
                'remarks' => $business->remarks,
                'archived_at' => $business->archived_at,
            ]);
            $businessMap[$business->id] = $copy->id;
        }

        $assistanceMap = [];
        foreach ($baseline->assistanceRecords()->get() as $record) {
            $copy = AssistanceRecord::create([
                'demo_workspace_id' => $target->id,
                'beneficiary_id' => $record->beneficiary_id ? ($beneficiaryMap[$record->beneficiary_id] ?? null) : null,
                'business_id' => $record->business_id ? ($businessMap[$record->business_id] ?? null) : null,
                'programme_id' => $programmeMap[$record->programme_id],
                'assistance_code' => $record->assistance_code,
                'assistance_type' => $record->assistance_type,
                'description' => $record->description,
                'quantity' => $record->quantity,
                'unit_value' => $record->unit_value,
                'financial_value' => $record->financial_value,
                'assistance_date' => $record->assistance_date,
                'assistance_stage' => $record->assistance_stage,
                'provided_by' => $record->provided_by,
                'recorded_by_id' => $record->recorded_by_id,
                'equipment_provided' => $record->equipment_provided,
                'training_provided' => $record->training_provided,
                'purpose' => $record->purpose,
                'remarks' => $record->remarks,
                'is_value_unknown' => $record->is_value_unknown,
                'archived_at' => $record->archived_at,
            ]);
            $assistanceMap[$record->id] = $copy->id;
        }

        $visitMap = [];
        foreach ($baseline->followUpVisits()->orderBy('follow_up_number')->get() as $visit) {
            $copy = FollowUpVisit::create([
                'demo_workspace_id' => $target->id,
                'business_id' => $businessMap[$visit->business_id],
                'beneficiary_id' => $beneficiaryMap[$visit->beneficiary_id],
                'assigned_officer_id' => $visit->assigned_officer_id,
                'visit_code' => $visit->visit_code,
                'follow_up_number' => $visit->follow_up_number,
                'scheduled_date' => $visit->scheduled_date,
                'visit_date' => $visit->visit_date,
                'visit_status' => $visit->visit_status,
                'visit_type' => $visit->visit_type,
                'purpose' => $visit->purpose,
                'additional_instructions' => $visit->additional_instructions,
                'previous_agreed_action' => $visit->previous_agreed_action,
                'previous_action_completed' => $visit->previous_action_completed,
                'previous_action_remarks' => $visit->previous_action_remarks,
                'is_operational' => $visit->is_operational,
                'equipment_functional' => $visit->equipment_functional,
                'equipment_used_regularly' => $visit->equipment_used_regularly,
                'beneficiary_active' => $visit->beneficiary_active,
                'raw_materials_available' => $visit->raw_materials_available,
                'has_operational_difficulties' => $visit->has_operational_difficulties,
                'operational_difficulties_description' => $visit->operational_difficulties_description,
                'customers_count' => $visit->customers_count,
                'monthly_revenue' => $visit->monthly_revenue,
                'monthly_expenses' => $visit->monthly_expenses,
                'monthly_net_profit' => $visit->monthly_net_profit,
                'performance_comparison' => $visit->performance_comparison,
                'financial_remarks' => $visit->financial_remarks,
                'has_challenges' => $visit->has_challenges,
                'challenge_description' => $visit->challenge_description,
                'requires_support' => $visit->requires_support,
                'support_type' => $visit->support_type,
                'support_description' => $visit->support_description,
                'support_priority' => $visit->support_priority,
                'welfare_independent_income' => $visit->welfare_independent_income,
                'welfare_household_contribution' => $visit->welfare_household_contribution,
                'welfare_financial_situation' => $visit->welfare_financial_situation,
                'welfare_additional_assistance' => $visit->welfare_additional_assistance,
                'welfare_new_skills' => $visit->welfare_new_skills,
                'welfare_independent_management' => $visit->welfare_independent_management,
                'welfare_equipment_effective' => $visit->welfare_equipment_effective,
                'welfare_training_required' => $visit->welfare_training_required,
                'welfare_difficulties' => $visit->welfare_difficulties,
                'welfare_assessment_notes' => $visit->welfare_assessment_notes,
                'welfare_recommended_assistance' => $visit->welfare_recommended_assistance,
                'overall_business_status' => $visit->overall_business_status,
                'officer_observations' => $visit->officer_observations,
                'beneficiary_feedback' => $visit->beneficiary_feedback,
                'recommended_action' => $visit->recommended_action,
                'next_agreed_action' => $visit->next_agreed_action,
                'responsible_person' => $visit->responsible_person,
                'next_follow_up_date' => $visit->next_follow_up_date,
                'is_draft' => $visit->is_draft,
                'draft_payload' => $visit->draft_payload,
                'submitted_at' => $visit->submitted_at,
                'cancelled_at' => $visit->cancelled_at,
            ]);
            $visitMap[$visit->id] = $copy->id;
        }

        $supportMap = [];
        foreach ($baseline->supportRequests()->get() as $req) {
            $copy = SupportRequest::create([
                'demo_workspace_id' => $target->id,
                'follow_up_visit_id' => $visitMap[$req->follow_up_visit_id],
                'business_id' => $businessMap[$req->business_id],
                'beneficiary_id' => $beneficiaryMap[$req->beneficiary_id],
                'requested_by_id' => $req->requested_by_id,
                'request_code' => $req->request_code,
                'request_type' => $req->request_type,
                'problem_description' => $req->problem_description,
                'requested_assistance' => $req->requested_assistance,
                'priority' => $req->priority,
                'status' => $req->status,
                'request_date' => $req->request_date,
                'management_remarks' => $req->management_remarks,
                'resolution_notes' => $req->resolution_notes,
                'resolution_date' => $req->resolution_date,
                'resolved_by_id' => $req->resolved_by_id,
                'assistance_record_id' => $req->assistance_record_id ? ($assistanceMap[$req->assistance_record_id] ?? null) : null,
            ]);
            $supportMap[$req->id] = $copy->id;
        }

        foreach ($baseline->activityLogs()->orderBy('occurred_at')->get() as $log) {
            ActivityLog::create([
                'demo_workspace_id' => $target->id,
                'business_id' => $log->business_id ? ($businessMap[$log->business_id] ?? null) : null,
                'beneficiary_id' => $log->beneficiary_id ? ($beneficiaryMap[$log->beneficiary_id] ?? null) : null,
                'follow_up_visit_id' => $log->follow_up_visit_id ? ($visitMap[$log->follow_up_visit_id] ?? null) : null,
                'support_request_id' => $log->support_request_id ? ($supportMap[$log->support_request_id] ?? null) : null,
                'actor_id' => $log->actor_id,
                'event_type' => $log->event_type,
                'title' => $log['title'],
                'description' => $log['description'],
                'occurred_at' => $log['occurred_at'],
            ]);
        }
    }
}

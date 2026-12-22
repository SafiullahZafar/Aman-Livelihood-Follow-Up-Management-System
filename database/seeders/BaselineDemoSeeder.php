<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BaselineDemoSeeder extends Seeder
{
    public function run(): void
    {
        $managerData = config('demo.accounts.programme_manager');
        $officerData = config('demo.accounts.field_officer');

        $manager = User::updateOrCreate(
            ['email' => $managerData['email']],
            [
                'name' => $managerData['name'],
                'password' => Hash::make($managerData['password']),
                'role' => User::ROLE_PROGRAMME_MANAGER,
                'designation' => $managerData['designation'],
                'avatar_initials' => $managerData['avatar_initials'],
            ]
        );

        $officer = User::updateOrCreate(
            ['email' => $officerData['email']],
            [
                'name' => $officerData['name'],
                'password' => Hash::make($officerData['password']),
                'role' => User::ROLE_FIELD_OFFICER,
                'designation' => $officerData['designation'],
                'avatar_initials' => $officerData['avatar_initials'],
            ]
        );

        // Remove and recreate immutable baseline workspace cleanly
        DemoWorkspace::where('workspace_key', 'baseline')->delete();

        $workspace = DemoWorkspace::create([
            'workspace_key' => 'baseline',
            'is_baseline' => true,
            'last_accessed_at' => now(),
        ]);

        $programme = Programme::create([
            'demo_workspace_id' => $workspace->id,
            'code' => 'AWO-PRG-001',
            'name' => "Women's Sustainable Livelihood Programme",
            'description' => 'Empowering deserving women through equipment, seed support, and structured business follow-ups to achieve sustainable household income.',
            'status' => 'Active',
        ]);

        $beneficiary = Beneficiary::create([
            'demo_workspace_id' => $workspace->id,
            'programme_id' => $programme->id,
            'assigned_officer_id' => $officer->id,
            'beneficiary_code' => 'AWO-BEN-001',
            'name' => 'Fatima Bibi',
            'gender' => 'Female',
            'city' => 'Multan',
            'district' => 'Multan',
            'province' => 'Punjab',
            'existing_skills' => 'Tailoring',
            'registration_date' => '2026-09-20',
            'status' => 'Active',
        ]);

        $business = Business::create([
            'demo_workspace_id' => $workspace->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_officer_id' => $officer->id,
            'business_code' => 'AWO-BUS-001',
            'name' => 'Fatima Home Tailoring',
            'category' => 'Home-Based Tailoring',
            'location' => 'Multan, Punjab',
            'starting_date' => '2026-09-24',
            'initial_assistance_value' => 50000,
            'operational_status' => 'Stable',
            'latest_monthly_revenue' => 42000,
            'latest_monthly_expenses' => 18000,
            'latest_monthly_profit' => 24000,
            'latest_customer_count' => 29,
            'next_agreed_action' => 'Maintain a delivery calendar and continue monitoring business performance.',
            'next_action_responsible' => 'Beneficiary',
            'next_visit_date' => '2027-01-22',
        ]);

        AssistanceRecord::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'programme_id' => $programme->id,
            'assistance_type' => 'Equipment, Supplies & Introductory Training',
            'assistance_date' => '2026-09-24',
            'financial_value' => 50000,
            'equipment_provided' => 'Sewing Machine, Basic Tailoring Equipment',
            'training_provided' => 'Introductory Business Training',
            'purpose' => 'Establish an independent home-based tailoring enterprise with initial fabric supplies and essential tools.',
        ]);

        // Month 1 Follow-Up
        $visit1 = FollowUpVisit::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_officer_id' => $officer->id,
            'visit_code' => 'VIS-001',
            'follow_up_number' => 1,
            'scheduled_date' => '2026-10-22',
            'visit_date' => '2026-10-22',
            'visit_status' => FollowUpVisit::STATUS_COMPLETED,
            'visit_type' => 'Physical Visit',
            'purpose' => 'Month 1 Follow-Up Assessment',
            'previous_agreed_action' => 'Set up sewing workstation and begin taking local tailoring orders.',
            'previous_action_completed' => 'Yes',
            'previous_action_remarks' => 'Workstation set up cleanly at home and initial orders received from neighbours.',
            'is_operational' => 'Yes',
            'equipment_functional' => 'Yes',
            'equipment_used_regularly' => 'Yes',
            'beneficiary_active' => 'Yes',
            'raw_materials_available' => 'Yes',
            'has_operational_difficulties' => 'Yes',
            'operational_difficulties_description' => 'Difficulty estimating fabric margins and setting consistent stitching rates.',
            'customers_count' => 8,
            'monthly_revenue' => 12000,
            'monthly_expenses' => 7000,
            'monthly_net_profit' => 5000,
            'performance_comparison' => 'First Month',
            'financial_remarks' => 'Encouraging first month of operations; needs structured pricing guidance.',
            'has_challenges' => 'Yes',
            'challenge_description' => 'The beneficiary is facing difficulties calculating product prices and managing business expenses.',
            'requires_support' => true,
            'support_type' => 'Business Training',
            'support_description' => 'Business pricing and financial management training.',
            'support_priority' => 'Medium',
            'overall_business_status' => 'Needs Support',
            'officer_observations' => 'The beneficiary has successfully started business operations but requires assistance with pricing and basic financial record keeping.',
            'beneficiary_feedback' => 'Orders are coming in steadily, but I am unsure how much to charge for complex designs.',
            'recommended_action' => 'Provide practical pricing worksheet and short financial management coaching.',
            'next_agreed_action' => 'Arrange financial management training and maintain a daily order register.',
            'responsible_person' => 'Both Beneficiary and Field Officer',
            'next_follow_up_date' => '2026-11-22',
            'is_draft' => false,
            'submitted_at' => '2026-10-22 14:30:00',
        ]);

        $support1 = SupportRequest::create([
            'demo_workspace_id' => $workspace->id,
            'follow_up_visit_id' => $visit1->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'requested_by_id' => $officer->id,
            'request_code' => 'REQ-001',
            'request_type' => 'Business Training',
            'problem_description' => 'The beneficiary is facing difficulties calculating product prices and managing business expenses.',
            'requested_assistance' => 'Business pricing and financial management training.',
            'priority' => 'Medium',
            'status' => SupportRequest::STATUS_RESOLVED,
            'request_date' => '2026-10-22',
            'management_remarks' => 'Approved one-on-one pricing & costing coaching session.',
            'resolution_notes' => 'Pricing and costing training provided.',
            'resolution_date' => '2026-11-05',
            'resolved_by_id' => $manager->id,
        ]);

        // Month 2 Follow-Up
        $visit2 = FollowUpVisit::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_officer_id' => $officer->id,
            'visit_code' => 'VIS-002',
            'follow_up_number' => 2,
            'scheduled_date' => '2026-11-22',
            'visit_date' => '2026-11-22',
            'visit_status' => FollowUpVisit::STATUS_COMPLETED,
            'visit_type' => 'Physical Visit',
            'purpose' => 'Month 2 Follow-Up Assessment',
            'previous_agreed_action' => 'Arrange financial management training and maintain a daily order register.',
            'previous_action_completed' => 'Yes',
            'previous_action_remarks' => 'Training completed and daily order register maintained.',
            'is_operational' => 'Yes',
            'equipment_functional' => 'Yes',
            'equipment_used_regularly' => 'Yes',
            'beneficiary_active' => 'Yes',
            'raw_materials_available' => 'Partially',
            'has_operational_difficulties' => 'Yes',
            'operational_difficulties_description' => 'Shortages of thread spools and lining fabric due to higher order volume.',
            'customers_count' => 17,
            'monthly_revenue' => 25000,
            'monthly_expenses' => 12000,
            'monthly_net_profit' => 13000,
            'performance_comparison' => 'Improved',
            'financial_remarks' => 'Revenue more than doubled after adopting structured pricing.',
            'has_challenges' => 'Yes',
            'challenge_description' => 'Increasing customer demand is creating shortages of thread and lining materials.',
            'requires_support' => true,
            'support_type' => 'Additional Supplies',
            'support_description' => 'Additional tailoring supplies.',
            'support_priority' => 'Medium',
            'overall_business_status' => 'Improving',
            'officer_observations' => 'The business has improved after training. The beneficiary is managing pricing more effectively and receiving additional customer orders.',
            'beneficiary_feedback' => 'The pricing register helped me track profit per suit clearly. Need extra thread and lining stock to keep up.',
            'recommended_action' => 'Deliver supplementary thread and lining pack and establish weekly stock checks.',
            'next_agreed_action' => 'Arrange additional supplies and introduce weekly stock monitoring.',
            'responsible_person' => 'Both Beneficiary and Field Officer',
            'next_follow_up_date' => '2026-12-22',
            'is_draft' => false,
            'submitted_at' => '2026-11-22 15:00:00',
        ]);

        $support2 = SupportRequest::create([
            'demo_workspace_id' => $workspace->id,
            'follow_up_visit_id' => $visit2->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'requested_by_id' => $officer->id,
            'request_code' => 'REQ-002',
            'request_type' => 'Additional Supplies',
            'problem_description' => 'Increasing customer demand is creating shortages of thread and lining materials.',
            'requested_assistance' => 'Additional tailoring supplies.',
            'priority' => 'Medium',
            'status' => SupportRequest::STATUS_RESOLVED,
            'request_date' => '2026-11-22',
            'management_remarks' => 'Supplies procurement approved for immediate dispatch.',
            'resolution_notes' => 'Thread and lining supplies delivered.',
            'resolution_date' => '2026-12-08',
            'resolved_by_id' => $manager->id,
        ]);

        // Month 3 Follow-Up
        $visit3 = FollowUpVisit::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_officer_id' => $officer->id,
            'visit_code' => 'VIS-003',
            'follow_up_number' => 3,
            'scheduled_date' => '2026-12-22',
            'visit_date' => '2026-12-22',
            'visit_status' => FollowUpVisit::STATUS_COMPLETED,
            'visit_type' => 'Physical Visit',
            'purpose' => 'Month 3 Follow-Up Assessment',
            'previous_agreed_action' => 'Arrange additional supplies and introduce weekly stock monitoring.',
            'previous_action_completed' => 'Yes',
            'previous_action_remarks' => 'Additional supplies received and weekly stock monitoring implemented.',
            'is_operational' => 'Yes',
            'equipment_functional' => 'Yes',
            'equipment_used_regularly' => 'Yes',
            'beneficiary_active' => 'Yes',
            'raw_materials_available' => 'Yes',
            'has_operational_difficulties' => 'No',
            'operational_difficulties_description' => null,
            'customers_count' => 29,
            'monthly_revenue' => 42000,
            'monthly_expenses' => 18000,
            'monthly_net_profit' => 24000,
            'performance_comparison' => 'Improved',
            'financial_remarks' => 'Consistent growth in customer base and strong net profit margin.',
            'has_challenges' => 'Yes',
            'challenge_description' => 'Managing delivery deadlines during busy periods.',
            'requires_support' => false,
            'support_type' => null,
            'support_description' => null,
            'support_priority' => null,
            'overall_business_status' => 'Stable',
            'officer_observations' => 'The business demonstrates consistent improvement in customer acquisition and monthly profitability. The beneficiary is independently managing daily operations.',
            'beneficiary_feedback' => 'Regular customers now refer others. I am confident managing orders and household expenses independently.',
            'recommended_action' => 'Adopt a simple wall delivery calendar for peak weeks.',
            'next_agreed_action' => 'Maintain a delivery calendar and continue monitoring business performance.',
            'responsible_person' => 'Beneficiary',
            'next_follow_up_date' => '2027-01-22',
            'is_draft' => false,
            'submitted_at' => '2026-12-22 11:30:00',
        ]);

        // Month 4 Scheduled Follow-Up
        $visit4 = FollowUpVisit::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $beneficiary->id,
            'assigned_officer_id' => $officer->id,
            'visit_code' => 'VIS-004',
            'follow_up_number' => 4,
            'scheduled_date' => '2027-01-22',
            'visit_date' => null,
            'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
            'visit_type' => 'Physical Visit',
            'purpose' => 'Month 4 Follow-Up Assessment',
            'previous_agreed_action' => 'Maintain a delivery calendar and continue monitoring business performance.',
            'is_draft' => false,
        ]);

        // Activity Timeline Logs
        $logs = [
            [
                'event_type' => 'assistance_provided',
                'title' => 'Initial assistance provided',
                'description' => 'Sewing Machine, Basic Tailoring Equipment, Initial Fabric Supplies, and Introductory Business Training delivered (PKR 50,000).',
                'occurred_at' => '2026-09-24 10:00:00',
                'follow_up_visit_id' => null,
                'support_request_id' => null,
                'actor_id' => $manager->id,
            ],
            [
                'event_type' => 'visit_completed',
                'title' => 'Month 1 follow-up completed',
                'description' => 'Recorded 8 customers, PKR 12,000 revenue, and PKR 5,000 net profit. Business status: Needs Support.',
                'occurred_at' => '2026-10-22 14:30:00',
                'follow_up_visit_id' => $visit1->id,
                'support_request_id' => null,
                'actor_id' => $officer->id,
            ],
            [
                'event_type' => 'support_requested',
                'title' => 'Training requested',
                'description' => 'Business pricing and financial management training requested for Fatima Home Tailoring.',
                'occurred_at' => '2026-10-22 14:35:00',
                'follow_up_visit_id' => $visit1->id,
                'support_request_id' => $support1->id,
                'actor_id' => $officer->id,
            ],
            [
                'event_type' => 'support_resolved',
                'title' => 'Support request resolved',
                'description' => 'Pricing and costing training provided.',
                'occurred_at' => '2026-11-05 16:00:00',
                'follow_up_visit_id' => $visit1->id,
                'support_request_id' => $support1->id,
                'actor_id' => $manager->id,
            ],
            [
                'event_type' => 'visit_completed',
                'title' => 'Month 2 follow-up completed',
                'description' => 'Recorded 17 customers, PKR 25,000 revenue, and PKR 13,000 net profit. Business status: Improving.',
                'occurred_at' => '2026-11-22 15:00:00',
                'follow_up_visit_id' => $visit2->id,
                'support_request_id' => null,
                'actor_id' => $officer->id,
            ],
            [
                'event_type' => 'support_requested',
                'title' => 'Supplies requested',
                'description' => 'Additional tailoring supplies (thread and lining materials) requested due to increased demand.',
                'occurred_at' => '2026-11-22 15:05:00',
                'follow_up_visit_id' => $visit2->id,
                'support_request_id' => $support2->id,
                'actor_id' => $officer->id,
            ],
            [
                'event_type' => 'support_resolved',
                'title' => 'Supplies delivered',
                'description' => 'Thread and lining supplies delivered.',
                'occurred_at' => '2026-12-08 13:15:00',
                'follow_up_visit_id' => $visit2->id,
                'support_request_id' => $support2->id,
                'actor_id' => $manager->id,
            ],
            [
                'event_type' => 'visit_completed',
                'title' => 'Month 3 follow-up completed',
                'description' => 'Recorded 29 customers, PKR 42,000 revenue, and PKR 24,000 net profit. Business status: Stable.',
                'occurred_at' => '2026-12-22 11:30:00',
                'follow_up_visit_id' => $visit3->id,
                'support_request_id' => null,
                'actor_id' => $officer->id,
            ],
            [
                'event_type' => 'visit_scheduled',
                'title' => 'Next visit scheduled',
                'description' => 'Month 4 follow-up visit (VIS-004) scheduled for 22 January 2027.',
                'occurred_at' => '2026-12-22 11:35:00',
                'follow_up_visit_id' => $visit4->id,
                'support_request_id' => null,
                'actor_id' => $officer->id,
            ],
        ];

        foreach ($logs as $log) {
            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'follow_up_visit_id' => $log['follow_up_visit_id'],
                'support_request_id' => $log['support_request_id'],
                'actor_id' => $log['actor_id'],
                'event_type' => $log['event_type'],
                'title' => $log['title'],
                'description' => $log['description'],
                'occurred_at' => $log['occurred_at'],
            ]);
        }
    }
}


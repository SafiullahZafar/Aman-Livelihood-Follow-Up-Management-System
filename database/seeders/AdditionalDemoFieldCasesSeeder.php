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
use Illuminate\Support\Collection;

class AdditionalDemoFieldCasesSeeder
{
    /**
     * @param Collection<int, User> $officers
     */
    public function seed(DemoWorkspace $workspace, Programme $programme, Collection $officers, User $manager): void
    {
        $officers = $officers->values();
        $cases = [
            ['Amna Parveen', 'Home-Based Tailoring', 'Tailoring', 'Lahore', 'Lahore', 'Lahore', 'Sewing equipment and fabric', 'Amna Stitching Corner'],
            ['Bushra Younis', 'Food Preparation', 'Cooking', 'Multan', 'Multan', 'Multan', 'Food preparation equipment', 'Bushra Home Kitchen'],
            ['Komal Rafiq', 'Retail Shop', 'Retail sales', 'Bahawalpur', 'Bahawalpur', 'Bahawalpur', 'Initial retail inventory', 'Komal Household Store'],
            ['Shazia Bano', 'Beauty Services', 'Beauty services', 'Rahim Yar Khan', 'Rahim Yar Khan', 'Rahim Yar Khan', 'Salon tools and products', 'Shazia Beauty Studio'],
            ['Farah Nazir', 'Handicrafts', 'Embroidery', 'Faisalabad', 'Faisalabad', 'Faisalabad', 'Handicraft materials', 'Farah Craft Works'],
            ['Noreen Akram', 'Agriculture', 'Kitchen gardening', 'Lodhran', 'Lodhran', 'Lodhran', 'Seeds and gardening tools', 'Noreen Garden Produce'],
            ['Saima Bashir', 'Food Preparation', 'Baking', 'Khanewal', 'Khanewal', 'Khanewal', 'Baking tools and supplies', 'Saima Bakes'],
            ['Uzma Riaz', 'Home-Based Tailoring', 'Tailoring', 'Vehari', 'Vehari', 'Vehari', 'Sewing equipment and fabric', 'Uzma Tailoring House'],
            ['Kiran Ashraf', 'Retail Shop', 'Small retail', 'Sahiwal', 'Sahiwal', 'Sahiwal', 'Initial retail inventory', 'Kiran General Store'],
            ['Sadia Iftikhar', 'Beauty Services', 'Hair and beauty', 'Lahore', 'Lahore', 'Lahore', 'Beauty service tools', 'Sadia Care Studio'],
            ['Rukhsana Javed', 'Handicrafts', 'Textile crafts', 'Multan', 'Multan', 'Multan', 'Craft materials and tools', 'Rukhsana Textile Crafts'],
            ['Aqsa Mahmood', 'Digital Services', 'Digital design', 'Bahawalpur', 'Bahawalpur', 'Bahawalpur', 'Computer accessories and training', 'Aqsa Digital Desk'],
            ['Madiha Saleem', 'Food Preparation', 'Preserves and snacks', 'Rahim Yar Khan', 'Rahim Yar Khan', 'Rahim Yar Khan', 'Food processing equipment', 'Madiha Kitchen Goods'],
            ['Samina Tariq', 'Agriculture', 'Poultry keeping', 'Lodhran', 'Lodhran', 'Lodhran', 'Starter poultry supplies', 'Samina Poultry Unit'],
            ['Erum Khalid', 'Home-Based Tailoring', 'Embroidery', 'Faisalabad', 'Faisalabad', 'Faisalabad', 'Embroidery tools and materials', 'Erum Embroidery Home'],
            ['Nazia Akbar', 'Retail Shop', 'Clothing retail', 'Khanewal', 'Khanewal', 'Khanewal', 'Initial clothing stock', 'Nazia Clothing Corner'],
            ['Lubna Shafiq', 'Handicrafts', 'Decorative crafts', 'Vehari', 'Vehari', 'Vehari', 'Craft tools and raw materials', 'Lubna Handmade Decor'],
            ['Sehrish Anwar', 'Freelancing', 'Digital services', 'Sahiwal', 'Sahiwal', 'Sahiwal', 'Computer and connectivity support', 'Sehrish Freelance Studio'],
            ['Yasmeen Aslam', 'Food Preparation', 'Catering', 'Bahawalpur', 'Bahawalpur', 'Bahawalpur', 'Cooking equipment and supplies', 'Yasmeen Catering Kitchen'],
        ];

        foreach ($cases as $index => [$name, $category, $skills, $city, $district, $province, $assistanceDescription, $businessName]) {
            $number = $index + 2;
            $officer = $officers->get(intdiv($number - 1, 2));
            if (! $officer instanceof User) {
                throw new \LogicException("No configured Field Officer exists for case {$number}; found {$officers->count()} accounts.");
            }
            $registrationDate = now()->setDate(2026, 9, 20)->addDays($index)->toDateString();
            $startingDate = now()->setDate(2026, 9, 24)->addDays($index)->toDateString();
            $startingValue = 28000 + ($index % 5) * 4000;
            $revenue = 26000 + ($index % 7) * 2300;
            $expenses = (int) round($revenue * (0.48 + (($index % 4) * 0.03)));
            $latestProfit = $revenue - $expenses;
            $customers = 18 + ($index % 13);
            $businessStatus = match ($index % 4) {
                0 => 'Stable',
                1 => 'Improving',
                2 => 'Needs Support',
                default => 'Under Assessment',
            };

            $beneficiary = Beneficiary::create([
                'demo_workspace_id' => $workspace->id,
                'programme_id' => $programme->id,
                'assigned_officer_id' => $officer->id,
                'beneficiary_code' => 'AWO-BEN-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT),
                'name' => $name,
                'gender' => 'Female',
                'age_group' => ['18–25 Years', '26–35 Years', '36–45 Years'][$index % 3],
                'city' => $city,
                'district' => $district,
                'province' => $province,
                'existing_skills' => $skills,
                'employment_status' => 'Self-Employed (Programme Supported)',
                'previous_occupation' => 'Informal home-based work',
                'previous_monthly_income' => 2500 + ($index * 250),
                'assistance_required' => $assistanceDescription,
                'livelihood_objectives' => "Grow {$skills} work into a reliable source of household income.",
                'registration_date' => $registrationDate,
                'enrollment_date' => $registrationDate,
                'status' => Beneficiary::STATUS_ACTIVE,
                'general_remarks' => 'Fictional seeded demonstration beneficiary.',
                'relevant_support_needs' => 'Routine business coaching and follow-up monitoring.',
            ]);

            $business = Business::create([
                'demo_workspace_id' => $workspace->id,
                'beneficiary_id' => $beneficiary->id,
                'programme_id' => $programme->id,
                'assigned_officer_id' => $officer->id,
                'business_code' => 'AWO-BUS-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT),
                'name' => $businessName,
                'category' => $category,
                'description' => "{$skills} livelihood business operated by {$name}.",
                'location' => "{$city}, {$province}",
                'province' => $province,
                'district' => $district,
                'city' => $city,
                'starting_date' => $startingDate,
                'initial_assistance_value' => $startingValue,
                'initial_assistance_summary' => $assistanceDescription,
                'operational_status' => 'Operational',
                'progress_status' => $businessStatus,
                'latest_monthly_revenue' => $revenue,
                'latest_monthly_expenses' => $expenses,
                'latest_monthly_profit' => $latestProfit,
                'latest_customer_count' => $customers,
                'next_agreed_action' => 'Continue monthly records and follow the agreed business improvement plan.',
                'next_action_responsible' => 'Beneficiary',
                'next_visit_date' => '2027-01-22',
            ]);

            $assistance = AssistanceRecord::create([
                'demo_workspace_id' => $workspace->id,
                'beneficiary_id' => $beneficiary->id,
                'business_id' => $business->id,
                'programme_id' => $programme->id,
                'assistance_code' => 'AST-' . str_pad((string) ($number + 4), 3, '0', STR_PAD_LEFT),
                'assistance_type' => 'Equipment',
                'description' => $assistanceDescription,
                'quantity' => 1,
                'unit_value' => $startingValue,
                'financial_value' => $startingValue,
                'assistance_date' => $startingDate,
                'assistance_stage' => AssistanceRecord::STAGE_INITIAL,
                'provided_by' => 'Programme Support Team',
                'recorded_by_id' => $manager->id,
                'equipment_provided' => $assistanceDescription,
                'purpose' => "Startup assistance for {$businessName}.",
                'remarks' => 'Fictional seeded demonstration assistance.',
                'is_value_unknown' => false,
            ]);

            $visits = [];
            $monthlyCustomers = [max(5, $customers - 12), max(10, $customers - 6), $customers];
            $monthlyRevenues = [(int) round($revenue * 0.38), (int) round($revenue * 0.68), $revenue];

            foreach ([1, 2, 3] as $month) {
                $monthlyExpenses = (int) round($monthlyRevenues[$month - 1] * (0.58 - (($index % 3) * 0.02)));
                $visit = FollowUpVisit::create([
                    'demo_workspace_id' => $workspace->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $beneficiary->id,
                    'assigned_officer_id' => $officer->id,
                    'visit_code' => 'VIS-' . str_pad((string) (4 + ($index * 4) + $month), 3, '0', STR_PAD_LEFT),
                    'follow_up_number' => $month,
                    'scheduled_date' => sprintf('2026-%02d-22', 9 + $month),
                    'visit_date' => sprintf('2026-%02d-22', 9 + $month),
                    'visit_status' => FollowUpVisit::STATUS_COMPLETED,
                    'visit_type' => 'Physical Visit',
                    'purpose' => "Month {$month} livelihood follow-up assessment.",
                    'previous_agreed_action' => $month > 1 ? 'Maintain records and apply the previous visit recommendations.' : null,
                    'previous_action_completed' => $month === 1 ? null : 'Partially',
                    'previous_action_remarks' => $month === 1 ? null : 'Progress reviewed with the beneficiary.',
                    'is_operational' => 'Yes',
                    'equipment_functional' => 'Yes',
                    'equipment_used_regularly' => 'Yes',
                    'beneficiary_active' => 'Yes',
                    'raw_materials_available' => 'Yes',
                    'has_operational_difficulties' => $month === 1 ? 'Yes' : 'No',
                    'operational_difficulties_description' => $month === 1 ? 'Needs support building a steady customer base.' : null,
                    'customers_count' => $monthlyCustomers[$month - 1],
                    'monthly_revenue' => $monthlyRevenues[$month - 1],
                    'monthly_expenses' => $monthlyExpenses,
                    'monthly_net_profit' => $monthlyRevenues[$month - 1] - $monthlyExpenses,
                    'performance_comparison' => $month === 1 ? 'First Month' : 'Improved',
                    'financial_remarks' => 'Fictional demonstration financial assessment.',
                    'has_challenges' => $month === 1 ? 'Yes' : 'No',
                    'challenge_description' => $month === 1 ? 'Building a regular customer base.' : null,
                    'requires_support' => $month === 1,
                    'support_type' => $month === 1 ? 'Business Training' : null,
                    'support_description' => $month === 1 ? 'Basic pricing and record-keeping guidance.' : null,
                    'support_priority' => $month === 1 ? 'Medium' : null,
                    'welfare_independent_income' => $month === 3 ? 'Yes' : 'Partially',
                    'welfare_household_contribution' => $month === 3 ? 'Moderately' : 'Limited Contribution',
                    'welfare_financial_situation' => 'Improved',
                    'welfare_additional_assistance' => $month === 1 ? 'Yes' : 'Partially',
                    'welfare_new_skills' => 'Yes',
                    'welfare_independent_management' => $month === 3 ? 'Yes' : 'Partially',
                    'welfare_equipment_effective' => 'Yes',
                    'welfare_training_required' => $month === 1 ? 'Yes' : 'No',
                    'welfare_difficulties' => 'Fictional demonstration assessment.',
                    'welfare_assessment_notes' => 'Progress and household livelihood outcomes reviewed.',
                    'welfare_recommended_assistance' => $month === 1 ? 'Provide basic business coaching.' : 'Continue routine monitoring.',
                    'overall_business_status' => $month === 3 ? $businessStatus : ($month === 1 ? 'Needs Support' : 'Improving'),
                    'officer_observations' => 'Fictional demonstration follow-up assessment.',
                    'beneficiary_feedback' => "{$name} shared feedback on business progress and household contribution.",
                    'recommended_action' => 'Continue business coaching and track monthly income.',
                    'next_agreed_action' => 'Maintain business records and prepare for the next field visit.',
                    'responsible_person' => 'Field Officer',
                    'next_follow_up_date' => '2027-01-22',
                    'is_draft' => false,
                    'submitted_at' => sprintf('2026-%02d-22 11:30:00', 9 + $month),
                ]);
                $visits[] = $visit;
            }

            $scheduledVisit = FollowUpVisit::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'assigned_officer_id' => $officer->id,
                'visit_code' => 'VIS-' . str_pad((string) (4 + ($index * 4) + 4), 3, '0', STR_PAD_LEFT),
                'follow_up_number' => 4,
                'scheduled_date' => '2027-01-22',
                'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
                'visit_type' => 'Physical Visit',
                'purpose' => 'Month 4 livelihood follow-up assessment.',
                'previous_agreed_action' => 'Maintain business records and prepare for the next field visit.',
            ]);

            $requestStatus = $index % 3 === 0 ? SupportRequest::STATUS_RESOLVED : SupportRequest::STATUS_PENDING;
            $supportRequest = SupportRequest::create([
                'demo_workspace_id' => $workspace->id,
                'follow_up_visit_id' => $visits[0]->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'requested_by_id' => $officer->id,
                'request_code' => 'REQ-' . str_pad((string) ($index + 3), 3, '0', STR_PAD_LEFT),
                'request_type' => 'Business Training',
                'problem_description' => 'Business coaching requested following the initial field assessment.',
                'requested_assistance' => 'Basic pricing and business record-keeping guidance.',
                'priority' => 'Medium',
                'status' => $requestStatus,
                'request_date' => '2026-10-22',
                'management_remarks' => $requestStatus === SupportRequest::STATUS_RESOLVED ? 'Coaching session approved.' : null,
                'resolution_notes' => $requestStatus === SupportRequest::STATUS_RESOLVED ? 'Introductory coaching was provided.' : null,
                'resolution_date' => $requestStatus === SupportRequest::STATUS_RESOLVED ? '2026-11-05' : null,
                'resolved_by_id' => $requestStatus === SupportRequest::STATUS_RESOLVED ? $manager->id : null,
            ]);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'actor_id' => $manager->id,
                'event_type' => 'assistance_provided',
                'title' => 'Initial livelihood assistance provided',
                'description' => "{$assistance->description} provided to {$name} (PKR " . number_format($startingValue) . ').',
                'occurred_at' => $startingDate . ' 10:00:00',
            ]);

            foreach ($visits as $visit) {
                ActivityLog::create([
                    'demo_workspace_id' => $workspace->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $beneficiary->id,
                    'follow_up_visit_id' => $visit->id,
                    'actor_id' => $officer->id,
                    'event_type' => 'visit_completed',
                    'title' => "Month {$visit->follow_up_number} follow-up completed",
                    'description' => "Recorded {$visit->customers_count} customers and PKR " . number_format($visit->monthly_net_profit) . ' net business income.',
                    'occurred_at' => $visit->submitted_at,
                ]);
            }

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'follow_up_visit_id' => $scheduledVisit->id,
                'actor_id' => $officer->id,
                'event_type' => 'visit_scheduled',
                'title' => 'Month 4 follow-up scheduled',
                'description' => "Next field visit for {$name} is scheduled for 22 January 2027.",
                'occurred_at' => '2026-12-22 11:35:00',
            ]);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $beneficiary->id,
                'follow_up_visit_id' => $visits[0]->id,
                'support_request_id' => $supportRequest->id,
                'actor_id' => $officer->id,
                'event_type' => 'support_requested',
                'title' => 'Business coaching requested',
                'description' => "Pricing and record-keeping support requested for {$businessName}.",
                'occurred_at' => '2026-10-22 14:35:00',
            ]);
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $manager = DB::table('users')->where('role', 'programme_manager')->first();
        $officer = DB::table('users')->where('role', 'field_officer')->first();

        // Backfill programmes
        DB::table('programmes')->whereNull('category')->update([
            'category' => "Women's Livelihood",
            'objectives' => 'Support deserving women to launch and sustain independent micro-enterprises through seed equipment, training, and structured follow-up.',
            'target_beneficiaries' => 'Deserving women with foundational vocational skills in Southern Punjab',
            'province' => 'Punjab',
            'district' => 'Multan',
            'city' => 'Multan',
            'starting_date' => '2026-09-01',
            'assigned_manager_id' => $manager?->id,
        ]);

        // Backfill beneficiaries
        DB::table('beneficiaries')->whereNull('enrollment_date')->update([
            'age_group' => '26–35 Years',
            'employment_status' => 'Self-Employed (Programme Supported)',
            'previous_occupation' => 'Occasional Home Stitching',
            'previous_monthly_income' => 3000,
            'assistance_required' => 'Sewing machine, tailoring equipment, initial fabric supplies, and introductory business training',
            'livelihood_objectives' => 'Establish a steady home-based tailoring service to support household expenses.',
            'enrollment_date' => '2026-09-20',
            'general_remarks' => 'Fictional demonstration beneficiary enrolled in the Women\'s Sustainable Livelihood Programme.',
            'relevant_support_needs' => 'Pricing guidance and bulk thread/lining replenishment as order volume grows.',
        ]);

        // Backfill businesses
        $businesses = DB::table('businesses')->get();
        foreach ($businesses as $biz) {
            $beneficiary = DB::table('beneficiaries')->where('id', $biz->beneficiary_id)->first();
            $progressStatus = match ($biz->operational_status) {
                'Stable', 'Improving', 'Needs Support' => $biz->operational_status,
                default => 'Under Assessment',
            };
            $operationalStatus = in_array($biz->operational_status, ['Temporarily Closed', 'Permanently Closed', 'Not Started'], true)
                ? $biz->operational_status
                : 'Operational';

            DB::table('businesses')->where('id', $biz->id)->update([
                'programme_id' => $biz->programme_id ?? $beneficiary?->programme_id,
                'description' => $biz->description ?? 'Home-based ladies tailoring and stitching enterprise serving local neighbourhood customers.',
                'province' => $biz->province ?? $beneficiary?->province ?? 'Punjab',
                'district' => $biz->district ?? $beneficiary?->district ?? 'Multan',
                'city' => $biz->city ?? $beneficiary?->city ?? 'Multan',
                'operational_status' => $operationalStatus,
                'progress_status' => $progressStatus,
                'initial_assistance_summary' => $biz->initial_assistance_summary ?? 'Sewing Machine (PKR 35,000), Basic Tailoring Equipment (PKR 5,000), Initial Fabric & Materials (PKR 7,000), Introductory Business Training (PKR 3,000)',
            ]);

            // Break down single aggregate PKR 50,000 record into 4 itemized Initial Assistance records
            $records = DB::table('assistance_records')->where('business_id', $biz->id)->get();
            if ($records->count() === 1 && (int) $records->first()->financial_value === 50000) {
                $old = $records->first();
                DB::table('assistance_records')->where('id', $old->id)->delete();

                $items = [
                    [
                        'assistance_code' => 'AST-001',
                        'assistance_type' => 'Equipment',
                        'description' => 'Sewing Machine',
                        'quantity' => 1,
                        'unit_value' => 35000,
                        'financial_value' => 35000,
                        'equipment_provided' => 'Sewing Machine',
                        'training_provided' => null,
                        'purpose' => 'Primary stitching equipment for home-based tailoring business.',
                    ],
                    [
                        'assistance_code' => 'AST-002',
                        'assistance_type' => 'Equipment',
                        'description' => 'Basic Tailoring Equipment',
                        'quantity' => 1,
                        'unit_value' => 5000,
                        'financial_value' => 5000,
                        'equipment_provided' => 'Basic Tailoring Equipment (scissors, measuring tape, irons, needles)',
                        'training_provided' => null,
                        'purpose' => 'Essential tailoring toolkit for cutting and finishing.',
                    ],
                    [
                        'assistance_code' => 'AST-003',
                        'assistance_type' => 'Raw Materials',
                        'description' => 'Initial Fabric and Materials',
                        'quantity' => 1,
                        'unit_value' => 7000,
                        'financial_value' => 7000,
                        'equipment_provided' => null,
                        'training_provided' => null,
                        'purpose' => 'Initial stock of fabric, thread, buttons, and lining.',
                    ],
                    [
                        'assistance_code' => 'AST-004',
                        'assistance_type' => 'Training',
                        'description' => 'Introductory Business Training',
                        'quantity' => 1,
                        'unit_value' => 3000,
                        'financial_value' => 3000,
                        'equipment_provided' => null,
                        'training_provided' => 'Introductory Business Training',
                        'purpose' => 'Orientation on basic order tracking and customer handling.',
                    ],
                ];

                foreach ($items as $item) {
                    DB::table('assistance_records')->insert([
                        'demo_workspace_id' => $old->demo_workspace_id,
                        'beneficiary_id' => $beneficiary?->id,
                        'business_id' => $biz->id,
                        'programme_id' => $old->programme_id,
                        'assistance_code' => $item['assistance_code'],
                        'assistance_type' => $item['assistance_type'],
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_value' => $item['unit_value'],
                        'financial_value' => $item['financial_value'],
                        'assistance_date' => $old->assistance_date,
                        'assistance_stage' => 'Initial Assistance',
                        'provided_by' => 'Programme Support Team',
                        'recorded_by_id' => $manager?->id,
                        'equipment_provided' => $item['equipment_provided'],
                        'training_provided' => $item['training_provided'],
                        'purpose' => $item['purpose'],
                        'remarks' => 'Initial livelihood startup package.',
                        'is_value_unknown' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Backfill Welfare Assessments for Month 1, 2, 3 completed visits
        DB::table('follow_up_visits')
            ->where('follow_up_number', 1)
            ->where('visit_status', 'Completed')
            ->whereNull('welfare_independent_income')
            ->update([
                'welfare_independent_income' => 'Partially',
                'welfare_household_contribution' => 'Limited Contribution',
                'welfare_financial_situation' => 'Improved',
                'welfare_additional_assistance' => 'Yes',
                'welfare_new_skills' => 'Yes',
                'welfare_independent_management' => 'Partially',
                'welfare_equipment_effective' => 'Yes',
                'welfare_training_required' => 'Yes',
                'welfare_difficulties' => 'Calculating product prices and managing business expenses.',
                'beneficiary_feedback' => 'I have started receiving tailoring orders, but I need guidance on setting prices and managing expenses.',
                'welfare_assessment_notes' => 'Fictional Demo Assessment: The beneficiary has successfully established a small tailoring business. Additional business management training is recommended.',
                'welfare_recommended_assistance' => 'Provide pricing and costing training.',
            ]);

        DB::table('follow_up_visits')
            ->where('follow_up_number', 2)
            ->where('visit_status', 'Completed')
            ->whereNull('welfare_independent_income')
            ->update([
                'welfare_independent_income' => 'Partially',
                'welfare_household_contribution' => 'Moderately',
                'welfare_financial_situation' => 'Improved',
                'welfare_additional_assistance' => 'Yes',
                'welfare_new_skills' => 'Yes',
                'welfare_independent_management' => 'Partially',
                'welfare_equipment_effective' => 'Yes',
                'welfare_training_required' => 'No',
                'welfare_difficulties' => 'Shortages of thread and lining materials due to rising customer orders.',
                'beneficiary_feedback' => 'The training helped me calculate prices properly. I am receiving more orders but need additional materials.',
                'welfare_assessment_notes' => 'Fictional Demo Assessment: The beneficiary demonstrates improved business management and increasing income. Additional supplies are recommended.',
                'welfare_recommended_assistance' => 'Deliver supplementary thread and lining supplies.',
            ]);

        DB::table('follow_up_visits')
            ->where('follow_up_number', 3)
            ->where('visit_status', 'Completed')
            ->whereNull('welfare_independent_income')
            ->update([
                'welfare_independent_income' => 'Yes',
                'welfare_household_contribution' => 'Significantly',
                'welfare_financial_situation' => 'Significantly Improved',
                'welfare_additional_assistance' => 'No',
                'welfare_new_skills' => 'Yes',
                'welfare_independent_management' => 'Yes',
                'welfare_equipment_effective' => 'Yes',
                'welfare_training_required' => 'No',
                'welfare_difficulties' => 'Managing delivery deadlines during busy periods.',
                'beneficiary_feedback' => 'I am managing customer orders independently and contributing more towards my household expenses.',
                'welfare_assessment_notes' => 'Fictional Demo Assessment: The business is demonstrating stable progress. Continued monitoring is recommended to assess long-term sustainability.',
                'welfare_recommended_assistance' => 'Maintain delivery calendar and routine monitoring.',
            ]);
    }

    public function down(): void
    {
        // Additive backfill; no destructive rollback needed.
    }
};


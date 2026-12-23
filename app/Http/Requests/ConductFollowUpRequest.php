<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConductFollowUpRequest extends FormRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('followUpVisit');

        return $visit && $this->user()?->can('conduct', $visit);
    }

    public function rules(): array
    {
        return [
            // Step 1: Visit Information
            'visit_date' => ['required', 'date'],
            'visit_type' => ['required', 'in:Physical Visit,Phone Follow-Up'],
            'previous_action_completed' => ['required', 'in:Yes,No,Partially'],
            'previous_action_remarks' => ['nullable', 'string', 'max:2000'],

            // Step 2: Business Operations
            'is_operational' => ['required', 'in:Yes,No,Temporarily Closed'],
            'equipment_functional' => ['required', 'in:Yes,No,Partially'],
            'equipment_used_regularly' => ['required', 'in:Yes,No'],
            'beneficiary_active' => ['required', 'in:Yes,No'],
            'raw_materials_available' => ['required', 'in:Yes,No,Partially'],
            'has_operational_difficulties' => ['required', 'in:Yes,No'],
            'operational_difficulties_description' => ['nullable', 'required_if:has_operational_difficulties,Yes', 'string', 'max:2000'],

            // Step 3: Financial Performance
            'customers_count' => ['required', 'integer', 'min:0', 'max:100000'],
            'monthly_revenue' => ['required', 'integer', 'min:0', 'max:100000000'],
            'monthly_expenses' => ['required', 'integer', 'min:0', 'max:100000000'],
            'performance_comparison' => ['required', 'in:Improved,Same,Declined,First Month'],
            'financial_remarks' => ['nullable', 'string', 'max:2000'],

            // Step 4: Challenges and Assistance Requirements
            'has_challenges' => ['required', 'in:Yes,No'],
            'challenge_description' => ['nullable', 'required_if:has_challenges,Yes', 'string', 'max:2000'],
            'requires_support' => ['required', 'boolean'],
            'support_type' => ['nullable', 'required_if:requires_support,1', 'in:Business Training,Technical Training,Raw Materials,Equipment Repair,Additional Supplies,Marketing Guidance,Other'],
            'support_description' => ['nullable', 'required_if:requires_support,1', 'string', 'max:2000'],
            'support_priority' => ['nullable', 'required_if:requires_support,1', 'in:Low,Medium,High'],

            // Step 5: Livelihood and Welfare Impact
            'welfare_independent_income' => ['required', 'in:Yes,Partially,No,Not Assessed'],
            'welfare_household_contribution' => ['required', 'in:Significantly,Moderately,Limited Contribution,No Contribution,Not Assessed'],
            'welfare_financial_situation' => ['required', 'in:Significantly Improved,Improved,No Change,Declined,Not Assessed'],
            'welfare_additional_assistance' => ['required', 'in:Yes,Partially,No,Not Assessed'],
            'welfare_new_skills' => ['required', 'in:Yes,No,Not Assessed'],
            'welfare_independent_management' => ['required', 'in:Yes,Partially,No,Not Assessed'],
            'welfare_equipment_effective' => ['required', 'in:Yes,Partially,No,Not Applicable,Not Assessed'],
            'welfare_training_required' => ['required', 'in:Yes,No,Not Assessed'],
            'welfare_difficulties' => ['nullable', 'string', 'max:2000'],
            'beneficiary_feedback' => ['nullable', 'string', 'max:3000'],
            'welfare_assessment_notes' => ['required', 'string', 'max:3000'],
            'welfare_recommended_assistance' => ['nullable', 'string', 'max:2000'],

            // Step 6: Field Officer Assessment and Next Actions
            'overall_business_status' => ['required', 'in:Needs Support,Improving,Stable,Temporarily Closed'],
            'officer_observations' => ['required', 'string', 'max:3000'],
            'recommended_action' => ['required', 'string', 'max:2000'],
            'next_agreed_action' => ['required', 'string', 'max:2000'],
            'responsible_person' => ['required', 'in:Beneficiary,Field Officer,Programme Manager,Beneficiary and Field Officer,Both Beneficiary and Field Officer'],
            'next_follow_up_date' => ['required', 'date', 'after:visit_date'],
        ];
    }
}

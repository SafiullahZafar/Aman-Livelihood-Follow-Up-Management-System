<?php

namespace Tests\Feature;

use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Database\Seeders\BaselineDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivelihoodDemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BaselineDemoSeeder::class);
    }

    public function test_normal_login_displays_organization_branding_and_demo_login_displays_generic_branding(): void
    {
        // Normal login -> Aman Welfare Organization + Ahmed Raza
        $this->post('/login', [
            'email' => 'ahmed.raza@amanwelfare.org.pk',
            'password' => 'Demo@2026',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Aman Welfare Organization')
            ->assertSee('Ahmed Raza');

        $this->post('/logout')->assertRedirect('/login');

        // Generic Demo login -> Demo Welfare + Demo (no Aman leakage)
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Demo Welfare')
            ->assertDontSee('Aman Welfare Organization')
            ->assertDontSee('Ahmed Raza');

        $csv = $this->get('/reports/export-csv')->assertOk()->streamedContent();
        $this->assertStringContainsString('Demo Welfare', $csv);
        $this->assertStringNotContainsString('Aman Welfare', $csv);
        $this->assertStringNotContainsString('AWO-', $csv);
    }

    public function test_programme_beneficiary_business_and_assistance_crud_and_calculations(): void
    {
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');

        $workspaceKey = session(DemoWorkspaceService::SESSION_KEY);
        $workspace = DemoWorkspace::where('workspace_key', $workspaceKey)->firstOrFail();

        // Verify itemized initial assistance for the original baseline case (4 items = PKR 50,000)
        $baselineBeneficiary = $workspace->beneficiaries()->where('beneficiary_code', 'AWO-BEN-001')->firstOrFail();
        $baselineAssistance = $workspace->assistanceRecords()->where('beneficiary_id', $baselineBeneficiary->id);
        $this->assertEquals(4, $baselineAssistance->count());
        $this->assertEquals(50000, (int) $baselineAssistance->sum('financial_value'));

        $manager = User::where('role', User::ROLE_PROGRAMME_MANAGER)->firstOrFail();
        $officer = User::where('role', User::ROLE_FIELD_OFFICER)->firstOrFail();

        // Create Programme
        $this->post('/programmes', [
            'name' => 'Rural Handicrafts Initiative',
            'category' => 'Handicrafts',
            'description' => 'Supporting rural artisans.',
            'objectives' => 'Increase household earnings.',
            'target_beneficiaries' => 'Women artisans',
            'province' => 'Punjab',
            'district' => 'Multan',
            'city' => 'Multan',
            'starting_date' => '2026-12-01',
            'assigned_manager_id' => $manager->id,
            'status' => 'Active',
        ])->assertRedirect();

        $programme = $workspace->programmes()->where('name', 'Rural Handicrafts Initiative')->firstOrFail();

        // Edit Programme
        $this->put("/programmes/{$programme->id}", [
            'name' => 'Rural Handicrafts Initiative Updated',
            'category' => 'Handicrafts',
            'description' => 'Updated description.',
            'objectives' => 'Increase household earnings.',
            'target_beneficiaries' => 'Women artisans',
            'province' => 'Punjab',
            'district' => 'Multan',
            'city' => 'Multan',
            'starting_date' => '2026-12-01',
            'assigned_manager_id' => $manager->id,
            'status' => 'Active',
        ])->assertRedirect();

        // Create Beneficiary
        $this->post('/beneficiaries', [
            'name' => 'Zainab Bibi',
            'gender' => 'Female',
            'age_group' => '26–35 Years',
            'province' => 'Punjab',
            'district' => 'Multan',
            'city' => 'Multan',
            'registration_date' => '2026-12-10',
            'existing_skills' => 'Embroidery',
            'employment_status' => 'Seeking Livelihood',
            'assistance_required' => 'Embroidery kit',
            'livelihood_objectives' => 'Home embroidery orders',
            'programme_id' => $programme->id,
            'assigned_officer_id' => $officer->id,
            'enrollment_date' => '2026-12-10',
            'status' => 'Active',
        ])->assertRedirect();

        $beneficiary = $workspace->beneficiaries()->where('name', 'Zainab Bibi')->firstOrFail();

        // Create Supported Business
        $this->post('/businesses', [
            'name' => 'Zainab Embroidery Studio',
            'beneficiary_id' => $beneficiary->id,
            'programme_id' => $programme->id,
            'category' => 'Handicrafts',
            'description' => 'Home-based hand embroidery.',
            'province' => 'Punjab',
            'district' => 'Multan',
            'city' => 'Multan',
            'starting_date' => '2026-12-12',
            'assigned_officer_id' => $officer->id,
            'operational_status' => 'Operational',
            'progress_status' => 'Under Assessment',
        ])->assertRedirect();

        $business = $workspace->businesses()->where('name', 'Zainab Embroidery Studio')->firstOrFail();

        // Record Assistance (Quantity 2 * Unit 4000 = PKR 8,000)
        $this->post('/assistance', [
            'beneficiary_id' => $beneficiary->id,
            'programme_id' => $programme->id,
            'business_id' => $business->id,
            'assistance_type' => 'Equipment',
            'description' => 'Embroidery Frames',
            'quantity' => 2,
            'unit_value' => 4000,
            'assistance_date' => '2026-12-12',
            'assistance_stage' => 'Initial Assistance',
            'provided_by' => 'Programme Team',
        ])->assertRedirect();

        $business->refresh();
        $this->assertEquals(8000, $business->initial_assistance_value);

        // Archive Business, Beneficiary, Programme
        $this->post("/businesses/{$business->id}/archive")->assertRedirect('/businesses');
        $this->post("/beneficiaries/{$beneficiary->id}/archive")->assertRedirect('/beneficiaries');
        $this->post("/programmes/{$programme->id}/archive")->assertRedirect('/programmes');

        $this->assertNotNull($business->fresh()->archived_at);
        $this->assertEquals(Beneficiary::STATUS_ARCHIVED, $beneficiary->fresh()->status);
        $this->assertEquals(Programme::STATUS_ARCHIVED, $programme->fresh()->status);
    }

    public function test_baseline_financial_and_welfare_calculations_on_reports(): void
    {
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');

        $this->get('/reports')
            ->assertOk()
            ->assertSee('Programme Impact Report')
            ->assertSee('PKR 79,000')
            ->assertSee('PKR 37,000')
            ->assertSee('PKR 42,000')
            ->assertSee('PKR 14,000')
            ->assertSee('380%')
            ->assertSee('262.5%');
    }

    public function test_try_month_three_reopen_conduct_with_welfare_assessment_and_reset(): void
    {
        $this->post('/demo-login/field_officer')->assertRedirect('/dashboard');

        // Reopen Month 3
        $this->post('/demo/reopen-month-three')->assertRedirect();

        $workspaceKey = session(DemoWorkspaceService::SESSION_KEY);
        $workspace = DemoWorkspace::where('workspace_key', $workspaceKey)->firstOrFail();

        $monthThree = $workspace->followUpVisits()->where('follow_up_number', 3)->firstOrFail();
        $this->assertEquals(FollowUpVisit::STATUS_SCHEDULED, $monthThree->visit_status);
        $this->assertNull($workspace->followUpVisits()
            ->where('business_id', $monthThree->business_id)
            ->where('follow_up_number', 4)
            ->first());

        // Cumulative income after reopening Month 3 = PKR 18,000 (5000 + 13000)
        $completedSum = (int) $workspace->followUpVisits()
            ->where('business_id', $monthThree->business_id)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->sum('monthly_net_profit');
        $this->assertEquals(18000, $completedSum);

        // Save Draft
        $this->postJson("/follow-ups/{$monthThree->id}/draft", ['customers_count' => 28])
            ->assertOk()
            ->assertJson(['saved' => true]);

        // Submit Month 3 with 7-step payload including Welfare Impact
        $this->post("/follow-ups/{$monthThree->id}/submit", [
            'visit_date' => '2026-12-22',
            'visit_type' => 'Physical Visit',
            'previous_action_completed' => 'Yes',
            'previous_action_remarks' => 'Supplies verified on site.',
            'is_operational' => 'Yes',
            'equipment_functional' => 'Yes',
            'equipment_used_regularly' => 'Yes',
            'beneficiary_active' => 'Yes',
            'raw_materials_available' => 'Yes',
            'has_operational_difficulties' => 'No',
            'customers_count' => 30,
            'monthly_revenue' => 45000,
            'monthly_expenses' => 19000,
            'performance_comparison' => 'Improved',
            'financial_remarks' => 'Strong demand.',
            'has_challenges' => 'Yes',
            'challenge_description' => 'Needs marketing guidance.',
            'requires_support' => '1',
            'support_type' => 'Marketing Guidance',
            'support_description' => 'Provide referral flyers.',
            'support_priority' => 'Low',
            'welfare_independent_income' => 'Yes',
            'welfare_household_contribution' => 'Significantly',
            'welfare_financial_situation' => 'Significantly Improved',
            'welfare_additional_assistance' => 'No',
            'welfare_new_skills' => 'Yes',
            'welfare_independent_management' => 'Yes',
            'welfare_equipment_effective' => 'Yes',
            'welfare_training_required' => 'No',
            'welfare_difficulties' => 'Peak delivery scheduling.',
            'beneficiary_feedback' => 'Confident managing orders.',
            'welfare_assessment_notes' => 'Stable progress recorded.',
            'welfare_recommended_assistance' => 'Routine monitoring.',
            'overall_business_status' => 'Stable',
            'officer_observations' => 'Business is thriving.',
            'recommended_action' => 'Maintain order calendar.',
            'next_agreed_action' => 'Continue tracking orders.',
            'responsible_person' => 'Beneficiary',
            'next_follow_up_date' => '2027-01-22',
        ])->assertRedirect("/follow-ups/{$monthThree->id}");

        $monthThree->refresh();
        $this->assertEquals(FollowUpVisit::STATUS_COMPLETED, $monthThree->visit_status);
        $this->assertEquals(26000, $monthThree->monthly_net_profit);
        $this->assertEquals('Yes', $monthThree->welfare_independent_income);

        // Duplicate submission prevented
        $this->post("/follow-ups/{$monthThree->id}/submit", [])->assertForbidden();

        // Reset Demo restores original 3-month baseline
        $this->post('/demo/reset')->assertRedirect('/dashboard');
        $restoredMonthThree = $workspace->followUpVisits()->where('follow_up_number', 3)->firstOrFail();
        $this->assertEquals(24000, $restoredMonthThree->monthly_net_profit);
        $this->assertEquals(23, $workspace->assistanceRecords()->count());
    }

    public function test_role_permissions_and_session_isolation(): void
    {
        $this->post('/demo-login/field_officer')->assertRedirect('/dashboard');

        // Field officer cannot access Programme Manager routes
        $this->get('/programmes/create')->assertForbidden();
        $this->get('/beneficiaries/create')->assertForbidden();
        $this->get('/businesses/create')->assertForbidden();
        $this->get('/reports')->assertOk()->assertSee('Programme Impact Report');
        $this->get('/reports/export-csv')->assertOk();
    }

    public function test_manager_can_manage_officer_module_access_and_officers_are_scoped_to_assigned_cases(): void
    {
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');
        $workspaceKey = session(DemoWorkspaceService::SESSION_KEY);
        $workspace = DemoWorkspace::where('workspace_key', $workspaceKey)->firstOrFail();

        $this->get('/officer-access')
            ->assertOk()
            ->assertSee('Field Officer Module Access')
            ->assertSee('2 assigned beneficiaries')
            ->assertSee('Sana Iqbal');

        $officer = User::where('email', 'sana.iqbal@amanwelfare.org.pk')->firstOrFail();
        $this->assertSame(2, $workspace->beneficiaries()->where('assigned_officer_id', $officer->id)->count());
        $assignedBeneficiary = $workspace->beneficiaries()->where('assigned_officer_id', $officer->id)->firstOrFail();
        $otherOfficer = User::where('email', 'noor.fatima@amanwelfare.org.pk')->firstOrFail();
        $this->get("/beneficiaries/{$assignedBeneficiary->id}")->assertOk();

        $permissions = User::defaultModulePermissions();
        $permissions['reports']['view'] = false;
        $permissions['reports']['export'] = false;
        $permissions['assistance']['view'] = false;
        $permissions['assistance']['create'] = true;

        $this->put("/officer-access/{$officer->id}", ['permissions' => $permissions])
            ->assertRedirect();
        $this->assertFalse($officer->fresh()->canAccessModule('reports'));

        $this->actingAs($officer->fresh())
            ->withSession([DemoWorkspaceService::SESSION_KEY => $workspace->workspace_key]);
        $this->get('/reports')->assertForbidden();
        $this->post('/demo/reopen-month-three')->assertForbidden();
        $this->get("/beneficiaries/{$assignedBeneficiary->id}")
            ->assertOk()
            ->assertDontSee('Detailed Assistance History')
            ->assertDontSee('Assistance History');
        $assignedBusiness = $workspace->businesses()->where('assigned_officer_id', $officer->id)->firstOrFail();
        $this->get("/businesses/{$assignedBusiness->id}")
            ->assertOk()
            ->assertDontSee('Assistance History (Itemized)')
            ->assertDontSee('Initial Assistance Provided');
        $otherBusiness = $workspace->businesses()->where('assigned_officer_id', $otherOfficer->id)->firstOrFail();
        $this->post('/assistance', [
            'beneficiary_id' => $assignedBeneficiary->id,
            'programme_id' => $assignedBeneficiary->programme_id,
            'business_id' => $otherBusiness->id,
            'assistance_type' => 'Equipment',
            'description' => 'Unauthorized cross-case equipment',
            'quantity' => 1,
            'unit_value' => 1000,
            'assistance_date' => '2026-12-22',
            'assistance_stage' => 'Additional Assistance',
            'provided_by' => 'Programme Support Team',
        ])->assertForbidden();

        $otherBeneficiary = $workspace->beneficiaries()->where('assigned_officer_id', $otherOfficer->id)->firstOrFail();
        $this->get("/beneficiaries/{$otherBeneficiary->id}")->assertForbidden();
    }

    public function test_baseline_seeder_creates_twenty_cases_for_ten_field_officers(): void
    {
        $workspace = DemoWorkspace::where('workspace_key', 'baseline')->firstOrFail();

        $this->assertSame(10, User::where('role', User::ROLE_FIELD_OFFICER)->count());
        $this->assertSame(20, $workspace->beneficiaries()->count());
        $this->assertSame(20, $workspace->businesses()->count());

        foreach (User::where('role', User::ROLE_FIELD_OFFICER)->get() as $officer) {
            $this->assertSame(2, $workspace->beneficiaries()->where('assigned_officer_id', $officer->id)->count());
            $this->assertSame(2, $workspace->businesses()->where('assigned_officer_id', $officer->id)->count());
        }
    }
}

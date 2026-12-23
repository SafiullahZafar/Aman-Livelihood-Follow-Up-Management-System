<?php

namespace Tests\Feature;

use App\Models\Beneficiary;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Database\Seeders\BaselineDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiUserAndOfficerManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BaselineDemoSeeder::class);
    }

    public function test_1_2_3_manager_sees_all_20_cases_while_officers_see_only_their_2_assigned_cases(): void
    {
        $manager = User::where('email', 'ahmed.raza@amanwelfare.org.pk')->firstOrFail();
        $ayesha = User::where('email', 'ayesha.khan@amanwelfare.org.pk')->firstOrFail();
        $sana = User::where('email', 'sana.iqbal@amanwelfare.org.pk')->firstOrFail();

        // TEST 1: Programme Manager sees all 10 officers and 20 beneficiaries
        $this->actingAs($manager)
            ->get('/officer-access')
            ->assertOk()
            ->assertSee('Field Officer Management')
            ->assertSee('Ayesha Khan')
            ->assertSee('Sana Iqbal');

        $this->actingAs($manager)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Aman Welfare Organization');

        $orgWorkspace = DemoWorkspace::where('workspace_key', DemoWorkspaceService::ORGANIZATION_WORKSPACE_KEY)->firstOrFail();
        $this->assertEquals(20, $orgWorkspace->beneficiaries()->count());
        $this->assertEquals(20, $orgWorkspace->businesses()->count());

        // TEST 2: Ayesha Khan sees only her 2 assigned beneficiaries
        $ayeshaBeneficiaries = $orgWorkspace->beneficiaries()->where('assigned_officer_id', $ayesha->id)->get();
        $sanaBeneficiaries = $orgWorkspace->beneficiaries()->where('assigned_officer_id', $sana->id)->get();
        $this->assertCount(2, $ayeshaBeneficiaries);
        $this->assertCount(2, $sanaBeneficiaries);

        $this->actingAs($ayesha)
            ->get('/beneficiaries')
            ->assertOk()
            ->assertSee($ayeshaBeneficiaries->first()->name)
            ->assertDontSee($sanaBeneficiaries->first()->name);

        // Ayesha cannot view Sana's beneficiary directly
        $this->actingAs($ayesha)
            ->get("/beneficiaries/{$sanaBeneficiaries->first()->id}")
            ->assertForbidden();

        // TEST 3: Sana Iqbal sees only her 2 assigned beneficiaries
        $this->actingAs($sana)
            ->get('/beneficiaries')
            ->assertOk()
            ->assertSee($sanaBeneficiaries->first()->name)
            ->assertDontSee($ayeshaBeneficiaries->first()->name);
    }

    public function test_4_5_6_case_transfer_permission_revocation_and_shared_org_persistence(): void
    {
        $manager = User::where('email', 'ahmed.raza@amanwelfare.org.pk')->firstOrFail();
        $ayesha = User::where('email', 'ayesha.khan@amanwelfare.org.pk')->firstOrFail();
        $sana = User::where('email', 'sana.iqbal@amanwelfare.org.pk')->firstOrFail();

        // Initialize shared organization workspace
        $this->actingAs($manager)->get('/dashboard')->assertOk();
        $orgWorkspace = DemoWorkspace::where('workspace_key', DemoWorkspaceService::ORGANIZATION_WORKSPACE_KEY)->firstOrFail();
        $programme = $orgWorkspace->programmes()->firstOrFail();

        $caseToTransfer = $orgWorkspace->beneficiaries()
            ->where('assigned_officer_id', $ayesha->id)
            ->orderByDesc('id')
            ->firstOrFail();

        // TEST 4: Transfer case from Ayesha to Sana
        $this->actingAs($manager)
            ->post('/officer-access/assign', [
                'programme_id' => $programme->id,
                'beneficiary_id' => $caseToTransfer->id,
                'to_officer_id' => $sana->id,
                'effective_date' => '2026-12-23',
                'reason' => 'Workload balancing',
            ])
            ->assertRedirect();

        $caseToTransfer->refresh();
        $this->assertEquals($sana->id, $caseToTransfer->assigned_officer_id);
        $this->assertEquals(1, $orgWorkspace->beneficiaries()->where('assigned_officer_id', $ayesha->id)->count());
        $this->assertEquals(3, $orgWorkspace->beneficiaries()->where('assigned_officer_id', $sana->id)->count());

        // Ayesha can no longer access the transferred beneficiary
        $this->actingAs($ayesha)
            ->get("/beneficiaries/{$caseToTransfer->id}")
            ->assertForbidden();

        // Sana now sees the transferred beneficiary
        $this->actingAs($sana)
            ->get("/beneficiaries/{$caseToTransfer->id}")
            ->assertOk();

        // TEST 5: Manager disables follow_ups.create for Ayesha -> Ayesha gets 403 on conduct
        $permissions = $ayesha->resolvedModulePermissions();
        $permissions['follow_ups']['create'] = false;

        $this->actingAs($manager)
            ->put("/officer-access/{$ayesha->id}", ['permissions' => $permissions])
            ->assertRedirect();

        $ayeshaVisit = $orgWorkspace->followUpVisits()
            ->where('assigned_officer_id', $ayesha->id)
            ->where('visit_status', FollowUpVisit::STATUS_SCHEDULED)
            ->firstOrFail();

        $this->actingAs($ayesha->fresh())
            ->get("/follow-ups/{$ayeshaVisit->id}/conduct")
            ->assertForbidden();

        // TEST 6: Re-enable permission, Sana conducts her scheduled visit, Manager sees it in shared org workspace
        $sanaVisit = $orgWorkspace->followUpVisits()
            ->where('assigned_officer_id', $sana->id)
            ->where('visit_status', FollowUpVisit::STATUS_SCHEDULED)
            ->firstOrFail();

        $this->actingAs($sana)
            ->post("/follow-ups/{$sanaVisit->id}/submit", [
                'visit_date' => '2026-12-23',
                'visit_type' => 'Physical Visit',
                'previous_action_completed' => 'Yes',
                'is_operational' => 'Yes',
                'equipment_functional' => 'Yes',
                'equipment_used_regularly' => 'Yes',
                'beneficiary_active' => 'Yes',
                'raw_materials_available' => 'Yes',
                'has_operational_difficulties' => 'No',
                'customers_count' => 15,
                'monthly_revenue' => 22000,
                'monthly_expenses' => 10000,
                'performance_comparison' => 'Improved',
                'has_challenges' => 'No',
                'requires_support' => '0',
                'welfare_independent_income' => 'Partially',
                'welfare_household_contribution' => 'Moderately',
                'welfare_financial_situation' => 'Improved',
                'welfare_additional_assistance' => 'No',
                'welfare_new_skills' => 'Yes',
                'welfare_independent_management' => 'Yes',
                'welfare_equipment_effective' => 'Yes',
                'welfare_training_required' => 'No',
                'welfare_assessment_notes' => 'Steady progress observed.',
                'overall_business_status' => 'Improving',
                'officer_observations' => 'Consistent customer demand.',
                'recommended_action' => 'Continue weekly tracking.',
                'next_agreed_action' => 'Maintain order book.',
                'responsible_person' => 'Beneficiary',
                'next_follow_up_date' => '2027-01-23',
            ])
            ->assertRedirect();

        $this->actingAs($manager)
            ->get("/follow-ups/{$sanaVisit->id}")
            ->assertOk()
            ->assertSee('Completed')
            ->assertSee('PKR 12,000');
    }

    public function test_officer_crud_activation_and_deactivation(): void
    {
        $manager = User::where('email', 'ahmed.raza@amanwelfare.org.pk')->firstOrFail();

        $this->actingAs($manager)->get('/officer-access/create')->assertOk();

        // Create new Field Officer
        $this->actingAs($manager)
            ->post('/officer-access', [
                'name' => 'Farah Jabeen',
                'email' => 'farah.jabeen@amanwelfare.org.pk',
                'password' => 'Officer@2026',
                'password_confirmation' => 'Officer@2026',
                'province' => 'Punjab',
                'district' => 'Multan',
                'city' => 'Multan',
                'joining_date' => '2026-12-01',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $farah = User::where('email', 'farah.jabeen@amanwelfare.org.pk')->firstOrFail();
        $this->assertTrue($farah->isFieldOfficer());
        $this->assertTrue($farah->isActive());

        // View Officer Profile
        $this->actingAs($manager)
            ->get("/officer-access/{$farah->id}")
            ->assertOk()
            ->assertSee('Farah Jabeen');

        // Deactivate Officer -> cannot sign in
        $this->actingAs($manager)
            ->post("/officer-access/{$farah->id}/toggle-status")
            ->assertRedirect();

        $this->assertFalse($farah->fresh()->isActive());
        $this->actingAs($manager)->post('/logout');

        $this->post('/login', [
            'email' => 'farah.jabeen@amanwelfare.org.pk',
            'password' => 'Officer@2026',
        ])->assertSessionHasErrors('email');
    }

    public function test_7_8_9_10_dedicated_demo_page_role_switching_isolation_and_branding(): void
    {
        // /demo renders generic Demo Welfare without Aman branding
        $this->get('/demo')
            ->assertOk()
            ->assertSee('Demo Welfare')
            ->assertSee('Explore as Programme Manager')
            ->assertSee('Explore as Field Officer')
            ->assertDontSee('Aman Welfare Organization')
            ->assertDontSee('ahmed.raza@amanwelfare.org.pk');

        // Normal user cannot use demo role switcher
        $manager = User::where('email', 'ahmed.raza@amanwelfare.org.pk')->firstOrFail();
        $this->actingAs($manager)
            ->post('/demo/switch-perspective')
            ->assertForbidden();
        $this->post('/logout');

        // Demo visitor enters as Programme Manager
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');
        $demoKey = session(DemoWorkspaceService::SESSION_KEY);
        $this->assertNotEquals(DemoWorkspaceService::ORGANIZATION_WORKSPACE_KEY, $demoKey);

        // Switch role within same demo workspace
        $this->post('/demo/switch-perspective')->assertRedirect();
        $this->assertEquals($demoKey, session(DemoWorkspaceService::SESSION_KEY));
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Demo Welfare')
            ->assertDontSee('Aman Welfare Organization');
    }
}


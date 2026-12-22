<?php

namespace Tests\Feature;

use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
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

    public function test_demo_login_and_role_permissions_work_correctly(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Aman Welfare Organization')
            ->assertSee('Demo')
            ->assertSee('Better follow-up. Stronger livelihoods.')
            ->assertSee('Demonstration Date: 21 December 2026')
            ->assertSee('Welcome Back')
            ->assertSee('Programme')
            ->assertSee('Manager')
            ->assertSee('Field')
            ->assertSee('Officer');

        // Quick login as Field Officer
        $this->post('/demo-login/field_officer')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Demo')->assertSee('Demo Welfare');
        $this->get('/beneficiaries')->assertOk()->assertSee('Fatima Bibi');
        $this->get('/businesses')->assertOk()->assertSee('Fatima Home Tailoring');

        // Field officer cannot access Programme Manager reports
        $this->get('/reports')->assertForbidden();

        // Switch perspective to Programme Manager
        $this->post('/demo/switch-perspective')->assertRedirect();
        $this->get('/dashboard')->assertOk()->assertSee('Demo');
        $this->get('/reports')
            ->assertOk()
            ->assertSee('Demo Welfare')
            ->assertSee('Three-Month Business Progress Report');
        $this->get('/reports/export-csv')->assertOk();
    }

    public function test_demo_shortcut_uses_demo_label_but_regular_login_uses_real_name(): void
    {
        $officer = User::where('email', config('demo.accounts.field_officer.email'))->firstOrFail();

        $this->post('/demo-login/field_officer')
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success', 'Exploring as Demo (Field Officer).');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSeeText('Welcome back, Demo')
            ->assertSee('Demo Welfare')
            ->assertDontSee('Aman Welfare Organization');

        $this->assertDatabaseHas('users', [
            'id' => $officer->id,
            'name' => 'Ayesha Khan',
            'avatar_initials' => 'AK',
        ]);

        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', [
            'email' => $officer->email,
            'password' => config('demo.accounts.field_officer.password'),
        ])
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success', 'Signed in as Ayesha Khan (Field Officer).');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSeeText('Welcome back, Ayesha Khan')
            ->assertSee('Aman Welfare Organization')
            ->assertDontSee('Demo Welfare');
    }

    public function test_baseline_three_month_totals_and_pages_render_accurately(): void
    {
        $this->post('/demo-login/programme_manager')->assertRedirect('/dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('PKR 50,000')
            ->assertSee('PKR 24,000')
            ->assertSee('Fatima Home Tailoring');

        $this->get('/reports')
            ->assertOk()
            ->assertSee('PKR 79,000')
            ->assertSee('PKR 37,000')
            ->assertSee('PKR 42,000')
            ->assertSee('PKR 14,000');

        $this->get('/visit-schedule')->assertOk()->assertSee('VIS-004');
        $this->get('/support-requests')->assertOk()->assertSee('REQ-001')->assertSee('REQ-002');
    }

    public function test_try_month_three_reopen_conduct_submit_and_reset_flow(): void
    {
        $this->post('/demo-login/field_officer')->assertRedirect('/dashboard');

        // Reopen Month 3
        $this->post('/demo/reopen-month-three')->assertRedirect();

        $workspaceKey = session(DemoWorkspaceService::SESSION_KEY);
        $workspace = DemoWorkspace::where('workspace_key', $workspaceKey)->firstOrFail();

        $monthThree = $workspace->followUpVisits()->where('follow_up_number', 3)->firstOrFail();
        $this->assertEquals(FollowUpVisit::STATUS_SCHEDULED, $monthThree->visit_status);
        $this->assertNull($workspace->followUpVisits()->where('follow_up_number', 4)->first());

        // Conduct Month 3 page loads
        $this->get("/follow-ups/{$monthThree->id}/conduct")->assertOk()->assertSee('Step 1');

        // Submit Month 3 with custom values + support request
        $response = $this->post("/follow-ups/{$monthThree->id}/submit", [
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
            'financial_remarks' => 'Strong December demand.',
            'has_challenges' => 'Yes',
            'challenge_description' => 'Needs marketing guidance for seasonal orders.',
            'requires_support' => '1',
            'support_type' => 'Marketing Guidance',
            'support_description' => 'Provide local referral flyers.',
            'support_priority' => 'Low',
            'overall_business_status' => 'Stable',
            'officer_observations' => 'Business is thriving independently.',
            'beneficiary_feedback' => 'Very satisfied with progress.',
            'recommended_action' => 'Maintain order calendar.',
            'next_agreed_action' => 'Continue tracking orders.',
            'responsible_person' => 'Beneficiary',
            'next_follow_up_date' => '2027-01-22',
        ]);

        $response->assertRedirect("/follow-ups/{$monthThree->id}");

        $monthThree->refresh();
        $this->assertEquals(FollowUpVisit::STATUS_COMPLETED, $monthThree->visit_status);
        $this->assertEquals(26000, $monthThree->monthly_net_profit);

        // Linked support request & Month 4 visit created
        $this->assertEquals(3, $workspace->supportRequests()->count());
        $this->assertNotNull($workspace->followUpVisits()->where('follow_up_number', 4)->first());

        // Duplicate submission prevented
        $this->post("/follow-ups/{$monthThree->id}/submit", [])->assertForbidden();

        // Reset Demo restores original 3-month baseline (2 support requests, profit 24000)
        $this->post('/demo/reset')->assertRedirect('/dashboard');
        $this->assertEquals(2, $workspace->supportRequests()->count());
        $restoredMonthThree = $workspace->followUpVisits()->where('follow_up_number', 3)->firstOrFail();
        $this->assertEquals(24000, $restoredMonthThree->monthly_net_profit);
    }

    public function test_session_workspaces_are_isolated_from_each_other(): void
    {
        // Visitor A logs in and reopens Month 3
        $this->post('/demo-login/field_officer')->assertRedirect('/dashboard');
        $this->post('/demo/reopen-month-three')->assertRedirect();

        $keyA = session(DemoWorkspaceService::SESSION_KEY);
        $workspaceA = DemoWorkspace::where('workspace_key', $keyA)->firstOrFail();
        $this->assertEquals(2, $workspaceA->followUpVisits()->where('visit_status', FollowUpVisit::STATUS_COMPLETED)->count());

        // Baseline remains untouched (3 completed visits)
        $baseline = DemoWorkspace::where('is_baseline', true)->firstOrFail();
        $this->assertEquals(3, $baseline->followUpVisits()->where('visit_status', FollowUpVisit::STATUS_COMPLETED)->count());
    }
}

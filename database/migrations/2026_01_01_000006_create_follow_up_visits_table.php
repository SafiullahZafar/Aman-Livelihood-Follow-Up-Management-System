<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_up_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demo_workspace_id')->constrained('demo_workspaces')->cascadeOnDelete();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->cascadeOnDelete();
            $table->foreignId('assigned_officer_id')->constrained('users')->cascadeOnDelete();
            $table->string('visit_code');
            $table->unsignedInteger('follow_up_number');
            $table->date('scheduled_date')->index();
            $table->date('visit_date')->nullable();
            $table->string('visit_status')->default('Scheduled')->index();
            $table->string('visit_type')->nullable();
            $table->string('purpose')->nullable();

            // Step 1: Previous action
            $table->text('previous_agreed_action')->nullable();
            $table->string('previous_action_completed')->nullable();
            $table->text('previous_action_remarks')->nullable();

            // Step 2: Business operation
            $table->string('is_operational')->nullable();
            $table->string('equipment_functional')->nullable();
            $table->string('equipment_used_regularly')->nullable();
            $table->string('beneficiary_active')->nullable();
            $table->string('raw_materials_available')->nullable();
            $table->string('has_operational_difficulties')->nullable();
            $table->text('operational_difficulties_description')->nullable();

            // Step 3: Financial performance (integer PKR)
            $table->integer('customers_count')->nullable();
            $table->integer('monthly_revenue')->nullable();
            $table->integer('monthly_expenses')->nullable();
            $table->integer('monthly_net_profit')->nullable();
            $table->string('performance_comparison')->nullable();
            $table->text('financial_remarks')->nullable();

            // Step 4: Challenges and support
            $table->string('has_challenges')->nullable();
            $table->text('challenge_description')->nullable();
            $table->boolean('requires_support')->default(false);
            $table->string('support_type')->nullable();
            $table->text('support_description')->nullable();
            $table->string('support_priority')->nullable();

            // Step 5: Field officer assessment
            $table->string('overall_business_status')->nullable();
            $table->text('officer_observations')->nullable();
            $table->text('beneficiary_feedback')->nullable();
            $table->text('recommended_action')->nullable();
            $table->text('next_agreed_action')->nullable();
            $table->string('responsible_person')->nullable();
            $table->date('next_follow_up_date')->nullable();

            // Draft & submission metadata
            $table->boolean('is_draft')->default(false);
            $table->json('draft_payload')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['demo_workspace_id', 'visit_code']);
            $table->index(['demo_workspace_id', 'business_id', 'follow_up_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_up_visits');
    }
};


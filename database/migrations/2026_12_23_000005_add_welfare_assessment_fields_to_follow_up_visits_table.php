<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('follow_up_visits', function (Blueprint $table) {
            $table->text('additional_instructions')->nullable()->after('purpose');

            // Step 5: Livelihood & Welfare Impact Assessment
            $table->string('welfare_independent_income')->nullable()->after('support_priority');
            $table->string('welfare_household_contribution')->nullable()->after('welfare_independent_income');
            $table->string('welfare_financial_situation')->nullable()->after('welfare_household_contribution');
            $table->string('welfare_additional_assistance')->nullable()->after('welfare_financial_situation');
            $table->string('welfare_new_skills')->nullable()->after('welfare_additional_assistance');
            $table->string('welfare_independent_management')->nullable()->after('welfare_new_skills');
            $table->string('welfare_equipment_effective')->nullable()->after('welfare_independent_management');
            $table->string('welfare_training_required')->nullable()->after('welfare_equipment_effective');
            $table->text('welfare_difficulties')->nullable()->after('welfare_training_required');
            $table->text('welfare_assessment_notes')->nullable()->after('welfare_difficulties');
            $table->text('welfare_recommended_assistance')->nullable()->after('welfare_assessment_notes');
            $table->timestamp('cancelled_at')->nullable()->after('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('follow_up_visits', function (Blueprint $table) {
            $table->dropColumn([
                'additional_instructions',
                'welfare_independent_income',
                'welfare_household_contribution',
                'welfare_financial_situation',
                'welfare_additional_assistance',
                'welfare_new_skills',
                'welfare_independent_management',
                'welfare_equipment_effective',
                'welfare_training_required',
                'welfare_difficulties',
                'welfare_assessment_notes',
                'welfare_recommended_assistance',
                'cancelled_at',
            ]);
        });
    }
};


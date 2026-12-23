<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('age_group')->nullable()->after('gender');
            $table->string('employment_status')->nullable()->after('existing_skills');
            $table->string('previous_occupation')->nullable()->after('employment_status');
            $table->integer('previous_monthly_income')->nullable()->after('previous_occupation');
            $table->text('assistance_required')->nullable()->after('previous_monthly_income');
            $table->text('livelihood_objectives')->nullable()->after('assistance_required');
            $table->date('enrollment_date')->nullable()->after('registration_date');
            $table->text('general_remarks')->nullable()->after('status');
            $table->text('relevant_support_needs')->nullable()->after('general_remarks');
            $table->timestamp('archived_at')->nullable()->after('relevant_support_needs');
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn([
                'age_group',
                'employment_status',
                'previous_occupation',
                'previous_monthly_income',
                'assistance_required',
                'livelihood_objectives',
                'enrollment_date',
                'general_remarks',
                'relevant_support_needs',
                'archived_at',
            ]);
        });
    }
};


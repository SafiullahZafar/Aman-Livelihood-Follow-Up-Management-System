<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demo_workspace_id')->constrained('demo_workspaces')->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->cascadeOnDelete();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('business_code');
            $table->string('name');
            $table->string('category')->index();
            $table->string('location');
            $table->date('starting_date');
            $table->integer('initial_assistance_value')->default(0);
            $table->string('operational_status')->default('Needs Support')->index();
            $table->integer('latest_monthly_revenue')->default(0);
            $table->integer('latest_monthly_expenses')->default(0);
            $table->integer('latest_monthly_profit')->default(0);
            $table->integer('latest_customer_count')->default(0);
            $table->text('next_agreed_action')->nullable();
            $table->string('next_action_responsible')->nullable();
            $table->date('next_visit_date')->nullable();
            $table->timestamps();

            $table->unique(['demo_workspace_id', 'business_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};


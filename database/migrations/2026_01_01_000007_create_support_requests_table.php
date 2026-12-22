<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demo_workspace_id')->constrained('demo_workspaces')->cascadeOnDelete();
            $table->foreignId('follow_up_visit_id')->constrained('follow_up_visits')->cascadeOnDelete();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->cascadeOnDelete();
            $table->foreignId('requested_by_id')->constrained('users')->cascadeOnDelete();
            $table->string('request_code');
            $table->string('request_type');
            $table->text('problem_description');
            $table->text('requested_assistance');
            $table->string('priority')->default('Medium')->index();
            $table->string('status')->default('Pending')->index();
            $table->date('request_date');
            $table->text('management_remarks')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->date('resolution_date')->nullable();
            $table->foreignId('resolved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['demo_workspace_id', 'request_code']);
            $table->index(['demo_workspace_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_requests');
    }
};


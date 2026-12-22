<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demo_workspace_id')->constrained('demo_workspaces')->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete();
            $table->foreignId('assigned_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('beneficiary_code');
            $table->string('name');
            $table->string('gender');
            $table->string('city')->index();
            $table->string('district');
            $table->string('province');
            $table->string('existing_skills');
            $table->date('registration_date');
            $table->string('status')->default('Active')->index();
            $table->timestamps();

            $table->unique(['demo_workspace_id', 'beneficiary_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};


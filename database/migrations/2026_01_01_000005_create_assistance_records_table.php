<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assistance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demo_workspace_id')->constrained('demo_workspaces')->cascadeOnDelete();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained('programmes')->cascadeOnDelete();
            $table->string('assistance_type');
            $table->date('assistance_date');
            $table->integer('financial_value')->default(0);
            $table->text('equipment_provided')->nullable();
            $table->text('training_provided')->nullable();
            $table->text('purpose')->nullable();
            $table->timestamps();

            $table->index(['demo_workspace_id', 'business_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistance_records');
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assistance_records', function (Blueprint $table) {
            $table->foreignId('business_id')->nullable()->change();
            $table->foreignId('beneficiary_id')->nullable()->after('demo_workspace_id')->constrained('beneficiaries')->cascadeOnDelete();
            $table->string('assistance_code')->nullable()->after('programme_id');
            $table->text('description')->nullable()->after('assistance_type');
            $table->unsignedInteger('quantity')->default(1)->after('description');
            $table->integer('unit_value')->nullable()->after('quantity');
            $table->integer('financial_value')->nullable()->change();
            $table->string('assistance_stage')->default('Initial Assistance')->after('assistance_date');
            $table->string('provided_by')->nullable()->after('assistance_stage');
            $table->foreignId('recorded_by_id')->nullable()->after('provided_by')->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable()->after('purpose');
            $table->boolean('is_value_unknown')->default(false)->after('remarks');
            $table->timestamp('archived_at')->nullable()->after('is_value_unknown');
        });
    }

    public function down(): void
    {
        Schema::table('assistance_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('beneficiary_id');
            $table->dropConstrainedForeignId('recorded_by_id');
            $table->dropColumn([
                'assistance_code',
                'description',
                'quantity',
                'unit_value',
                'assistance_stage',
                'provided_by',
                'remarks',
                'is_value_unknown',
                'archived_at',
            ]);
        });
    }
};


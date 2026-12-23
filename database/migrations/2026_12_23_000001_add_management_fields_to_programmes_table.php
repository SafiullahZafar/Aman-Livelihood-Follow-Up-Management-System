<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programmes', function (Blueprint $table) {
            $table->string('category')->nullable()->after('name');
            $table->text('objectives')->nullable()->after('description');
            $table->text('target_beneficiaries')->nullable()->after('objectives');
            $table->string('province')->nullable()->after('target_beneficiaries');
            $table->string('district')->nullable()->after('province');
            $table->string('city')->nullable()->after('district');
            $table->date('starting_date')->nullable()->after('city');
            $table->date('expected_ending_date')->nullable()->after('starting_date');
            $table->foreignId('assigned_manager_id')->nullable()->after('expected_ending_date')->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('programmes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_manager_id');
            $table->dropColumn([
                'category',
                'objectives',
                'target_beneficiaries',
                'province',
                'district',
                'city',
                'starting_date',
                'expected_ending_date',
                'archived_at',
            ]);
        });
    }
};


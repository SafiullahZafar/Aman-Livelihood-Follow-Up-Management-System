<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->foreignId('programme_id')->nullable()->after('beneficiary_id')->constrained('programmes')->nullOnDelete();
            $table->text('description')->nullable()->after('category');
            $table->string('province')->nullable()->after('location');
            $table->string('district')->nullable()->after('province');
            $table->string('city')->nullable()->after('district');
            $table->string('progress_status')->default('Under Assessment')->after('operational_status');
            $table->text('initial_assistance_summary')->nullable()->after('initial_assistance_value');
            $table->text('remarks')->nullable()->after('next_visit_date');
            $table->timestamp('archived_at')->nullable()->after('remarks');
        });
    }

    public function down(): void
    {
        Schema::table('businesses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('programme_id');
            $table->dropColumn([
                'description',
                'province',
                'district',
                'city',
                'progress_status',
                'initial_assistance_summary',
                'remarks',
                'archived_at',
            ]);
        });
    }
};


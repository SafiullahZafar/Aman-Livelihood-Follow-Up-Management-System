<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('officer_code')->nullable()->unique()->after('id');
            $table->foreignId('assigned_programme_id')->nullable()->after('role')->constrained('programmes')->nullOnDelete();
            $table->string('province')->nullable()->after('avatar_initials');
            $table->string('district')->nullable()->after('province');
            $table->string('city')->nullable()->after('district');
            $table->date('joining_date')->nullable()->after('city');
            $table->boolean('is_active')->default(true)->after('joining_date')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_programme_id');
            $table->dropColumn([
                'officer_code',
                'province',
                'district',
                'city',
                'joining_date',
                'is_active',
            ]);
        });
    }
};


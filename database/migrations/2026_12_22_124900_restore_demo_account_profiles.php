<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('email', 'ahmed.raza@amanwelfare.org.pk')
            ->update([
                'name' => 'Ahmed Raza',
                'avatar_initials' => 'AR',
            ]);

        DB::table('users')
            ->where('email', 'ayesha.khan@amanwelfare.org.pk')
            ->update([
                'name' => 'Ayesha Khan',
                'avatar_initials' => 'AK',
            ]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'ahmed.raza@amanwelfare.org.pk')
            ->update([
                'name' => 'Demo',
                'avatar_initials' => 'DM',
            ]);

        DB::table('users')
            ->where('email', 'ayesha.khan@amanwelfare.org.pk')
            ->update([
                'name' => 'Demo',
                'avatar_initials' => 'DM',
            ]);
    }
};

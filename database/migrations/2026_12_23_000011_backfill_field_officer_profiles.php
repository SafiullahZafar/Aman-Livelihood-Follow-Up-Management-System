<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $programme = DB::table('programmes')->orderBy('id')->first();
        $officers = DB::table('users')
            ->where('role', 'field_officer')
            ->orderBy('id')
            ->get();

        foreach ($officers as $index => $officer) {
            $code = 'AWO-OFF-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            DB::table('users')
                ->where('id', $officer->id)
                ->update([
                    'officer_code' => $officer->officer_code ?? $code,
                    'assigned_programme_id' => $officer->assigned_programme_id ?? $programme?->id,
                    'province' => $officer->province ?? 'Punjab',
                    'district' => $officer->district ?? 'Multan',
                    'city' => $officer->city ?? 'Multan',
                    'joining_date' => $officer->joining_date ?? '2026-09-01',
                    'is_active' => true,
                ]);
        }
    }

    public function down(): void
    {
        // Additive backfill only.
    }
};


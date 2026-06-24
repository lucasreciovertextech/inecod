<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('working_days')
            ->whereNotIn('doctor_id', DB::table('users')->pluck('id'))
            ->delete();

        DB::table('studies')
            ->whereNotNull('patient_id')
            ->whereNotIn('patient_id', DB::table('patients')->pluck('id'))
            ->update(['patient_id' => null]);

        DB::table('surgeries')
            ->whereNotNull('patient_id')
            ->whereNotIn('patient_id', DB::table('patients')->pluck('id'))
            ->update(['patient_id' => null]);

        $foreignKeys = [
            ['doctor_data', 'doctor_id', 'users', 'id', 'fk_doctor_data_doctor'],
            ['working_days', 'doctor_id', 'users', 'id', 'fk_working_days_doctor'],
            ['records', 'patient_id', 'patients', 'id', 'fk_records_patient'],
            ['studies', 'patient_id', 'patients', 'id', 'fk_studies_patient'],
            ['surgeries', 'patient_id', 'patients', 'id', 'fk_surgeries_patient'],
        ];

        foreach ($foreignKeys as [$table, $column, $refTable, $refColumn, $name]) {
            if ($this->foreignKeyExists($table, $name)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($column, $refTable, $refColumn, $name): void {
                $blueprint->foreign($column, $name)
                    ->references($refColumn)
                    ->on($refTable)
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        $names = [
            'fk_doctor_data_doctor',
            'fk_working_days_doctor',
            'fk_records_patient',
            'fk_studies_patient',
            'fk_surgeries_patient',
        ];

        $tables = ['doctor_data', 'working_days', 'records', 'studies', 'surgeries'];

        foreach ($tables as $i => $table) {
            if ($this->foreignKeyExists($table, $names[$i])) {
                Schema::table($table, function (Blueprint $blueprint) use ($names, $i): void {
                    $blueprint->dropForeign($names[$i]);
                });
            }
        }
    }

    private function foreignKeyExists(string $table, string $name): bool
    {
        $result = DB::selectOne(
            'SELECT COUNT(*) AS cnt FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?',
            [$table, $name]
        );

        return (int) ($result->cnt ?? 0) > 0;
    }
};

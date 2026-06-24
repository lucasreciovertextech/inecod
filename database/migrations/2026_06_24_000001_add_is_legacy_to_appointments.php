<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('appointments', 'is_legacy')) {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->boolean('is_legacy')->default(true)->after('id');
            });

            DB::table('appointments')->update(['is_legacy' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('appointments', 'is_legacy')) {
            Schema::table('appointments', function (Blueprint $table): void {
                $table->dropColumn('is_legacy');
            });
        }
    }
};
